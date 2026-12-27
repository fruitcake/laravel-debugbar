<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\Console;

use DebugBar\Storage\FileStorage;
use Fruitcake\LaravelDebugbar\DataCollector\QueryCollector;
use Fruitcake\LaravelDebugbar\LaravelDebugbar;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Exercises the console commands against data the collectors really produced,
 * rather than hand written fixtures, so the commands stay in sync with the
 * actual output shape.
 *
 * Note that `runningInConsole()` is true under PHPUnit, so the request collector
 * always takes its CLI branch here and no HTTP status is available. Status code
 * handling is covered by the fixture based tests in FindCommandTest.
 */
class ConsoleIntegrationTest extends TestCase
{
    private string $dir;

    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('debugbar.enabled', true);
        $app['config']->set('debugbar.storage.enabled', true);

        // These tests only care about the query collector, and reporting an
        // exception would otherwise pull in the message collectors too.
        $app['config']->set('debugbar.collectors.messages', false);
        $app['config']->set('debugbar.collectors.log', false);
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->dir = storage_path('debugbar-console-test');
        File::deleteDirectory($this->dir);
        File::ensureDirectoryExists($this->dir);

        $debugbar = app(LaravelDebugbar::class);
        $debugbar->enable();
        $debugbar->boot();
        $debugbar->setStorage(new FileStorage($this->dir));
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);

        parent::tearDown();
    }

    /** Run the work the collectors should see, then store and return the id. */
    private function capture(callable $work): string
    {
        $work();

        $debugbar = app(LaravelDebugbar::class);
        $debugbar->collect();

        $found = $debugbar->getStorage()->find([], 1);
        static::assertNotEmpty($found, 'Nothing was written to the storage');

        return $found[0]['id'];
    }

    public function testDetectsNPlusOneInRealCollectedQueries(): void
    {
        DB::statement('create table console_users (id integer primary key, name text)');
        DB::statement('create table console_posts (id integer primary key, user_id integer)');
        DB::insert('insert into console_users (id, name) values (1, ?), (2, ?), (3, ?)', ['a', 'b', 'c']);

        $id = $this->capture(function () {
            // A deliberate N+1: same SQL, a different binding each time.
            foreach (DB::select('select * from console_users') as $user) {
                DB::select('select * from console_posts where user_id = ?', [$user->id]);
            }

            return 'ok';
        });

        Artisan::call('debugbar:queries', ['id' => $id, '--json' => true]);
        $queries = json_decode(Artisan::output(), true);
        static::assertCount(1, $queries['n_plus_one_groups'], 'the per-user lookup should be one N+1 group');
        static::assertSame(3, $queries['n_plus_one_groups'][0]['count']);
        static::assertStringContainsString('console_posts', $queries['n_plus_one_groups'][0]['sql']);
        // The collector renders bindings into the SQL, so the three statements differ
        // textually. Only literal-stripping normalization groups them.
        static::assertStringContainsString('user_id = 1', $queries['statements'][5]['sql']);
        static::assertSame([], $queries['duplicate_groups'], 'differing bindings are not exact duplicates');

        Artisan::call('debugbar:find', ['--issues' => true, '--min-duplicates' => 1]);
        static::assertStringContainsString('N+1 group(s)', Artisan::output());
    }

    public function testSurfacesFailedQueriesFromRealCollectedData(): void
    {
        $id = $this->capture(function () {
            try {
                DB::select('select * from table_that_does_not_exist');
            } catch (\Throwable $e) {
                // The collector hooks the exception reporter, not the catch site.
                report($e);
            }

            return 'ok';
        });

        Artisan::call('debugbar:queries', ['id' => $id]);
        $output = Artisan::output();

        static::assertStringContainsString('1 failed', $output);
        static::assertStringContainsString('FAILED', $output);
        static::assertStringContainsString('table_that_does_not_exist', $output);

        Artisan::call('debugbar:find', ['--issues' => true]);
        static::assertStringContainsString('1 failed query', Artisan::output());
    }

    public function testGetSummaryRendersWithoutDumpingArrays(): void
    {
        $id = $this->capture(fn() => DB::select('select 1'));

        Artisan::call('debugbar:get', ['id' => $id]);
        $output = Artisan::output();

        static::assertStringContainsString($id, $output);
        static::assertStringNotContainsString('array:', $output, 'collector summaries must be single line');
    }

    public function testHandlesTheTransactionStatementsThatCarryNoSlowKey(): void
    {
        $id = $this->capture(function () {
            DB::statement('create table console_tx (id integer primary key)');

            return 'ok';
        });

        // Connection/transaction statements have no `slow` key at all.
        Artisan::call('debugbar:queries', ['id' => $id]);
        static::assertStringContainsString('console_tx', Artisan::output());
    }

    #[DataProvider('queryCollectionLimits')]
    public function testRepeatedCollectionPreservesStoredQueryCounts(
        ?int $softLimit,
        ?int $hardLimit,
        int $visible,
        int $excluded,
        int $visibleAfterQuery,
        int $excludedAfterQuery,
    ): void {
        $debugbar = app(LaravelDebugbar::class);
        $connection = DB::connection();
        $connection->getPdo();
        $collector = $debugbar->getCollector('queries');
        static::assertInstanceOf(QueryCollector::class, $collector);
        $collector->reset();
        $collector->setLimits($softLimit, $hardLimit);
        $collector->addMessage('Query checkpoint');

        foreach (range(1, 3) as $value) {
            $connection->select('select ? as n', [$value]);
        }

        $storage = $debugbar->getStorage();
        static::assertInstanceOf(FileStorage::class, $storage);

        for ($collection = 0; $collection < 3; $collection++) {
            $debugbar->collect();
            $queries = $storage->get($debugbar->getCurrentRequestId())['queries'];

            static::assertSame(3, $queries['nb_statements']);
            static::assertSame($visible, $queries['count']);
            static::assertSame($visible, $queries['nb_visible_statements']);
            static::assertSame($excluded, $queries['nb_excluded_statements']);
            static::assertCount($visible, array_filter(
                $queries['statements'],
                static fn(array $statement): bool => $statement['type'] === 'query',
            ));
            static::assertContains('Query checkpoint', array_column($queries['statements'], 'sql'));
        }

        $connection->select('select 4');
        $debugbar->collect();
        $queries = $storage->get($debugbar->getCurrentRequestId())['queries'];

        static::assertSame(4, $queries['nb_statements']);
        static::assertSame($visibleAfterQuery, $queries['count']);
        static::assertSame($visibleAfterQuery, $queries['nb_visible_statements']);
        static::assertSame($excludedAfterQuery, $queries['nb_excluded_statements']);
    }

    public static function queryCollectionLimits(): array
    {
        return [
            'soft limit' => [1, null, 3, 0, 4, 0],
            'hard limit' => [null, 2, 2, 1, 2, 2],
            'both limits' => [1, 2, 2, 1, 2, 2],
            'no limits' => [null, null, 3, 0, 4, 0],
            'at limits' => [3, 3, 3, 0, 3, 1],
        ];
    }

    public function testRepeatedCollectionPreservesTransactionCounts(): void
    {
        $debugbar = app(LaravelDebugbar::class);
        $connection = DB::connection();
        $connection->getPdo();
        $collector = $debugbar->getCollector('queries');
        static::assertInstanceOf(QueryCollector::class, $collector);
        $collector->reset();
        $collector->setLimits(1, null);

        $connection->beginTransaction();
        try {
            $connection->select('select 1');
            $connection->select('select 2');

            for ($collection = 0; $collection < 3; $collection++) {
                $queries = $debugbar->collect()['queries'];

                static::assertSame(2, $queries['nb_statements']);
                static::assertSame(3, $queries['count']);
                static::assertSame(3, $queries['nb_visible_statements']);
                static::assertSame(0, $queries['nb_excluded_statements']);
                static::assertCount(1, array_filter(
                    $queries['statements'],
                    static fn(array $statement): bool => $statement['type'] === 'transaction',
                ));
            }
        } finally {
            $connection->rollBack();
        }
    }

}
