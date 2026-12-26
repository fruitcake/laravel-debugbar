<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\DataCollector\QueryCollector;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;

class QueryCollectorTest extends TestCase
{
    use RefreshDatabase;

    public function testItReplacesQuestionMarksBindingsCorrectly()
    {
        $this->loadLaravelMigrations();

        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector  = debugbar()->getCollector('queries');
        $collector->addQuery(new QueryExecuted(
            "SELECT ('[1, 2, 3]'::jsonb ?? ?) as a, ('[4, 5, 6]'::jsonb ??| ?) as b, 'hello world ? example ??' as c",
            [3, '{4}'],
            0,
            $this->app['db']->connection(),
        ));

        tap($collector->collect(), function (array $collection) {
            $this->assertEquals(1, $collection['nb_statements']);

            tap(Arr::first($collection['statements']), function (array $statement) {
                $this->assertEquals([3, '{4}'], $statement['params']);
                $this->assertEquals(<<<SQL
                    SELECT ('[1, 2, 3]'::jsonb ? 3) as a, ('[4, 5, 6]'::jsonb ?| '{4}') as b, 'hello world ? example ??' as c
                    SQL, $statement['sql']);
            });
        });
    }

    public function testDollarBindingsArePresentedCorrectly()
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->addQuery(new QueryExecuted(
            "SELECT a FROM b WHERE c = ? AND d = ? AND e = ?",
            ['$10', '$2y$10_DUMMY_BCRYPT_HASH', '$_$$_$$$_$2_$3'],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertEquals(
                "SELECT a FROM b WHERE c = '$10' AND d = '$2y$10_DUMMY_BCRYPT_HASH' AND e = '\$_$\$_$$\$_$2_$3'",
                $statement['sql'],
            );
        });
    }

    public function testItAcceptsNonStringMessages(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->addMessage(42);

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertSame('42', $statement['sql']);
        });
    }

    public function testResultModeForSelectQuery(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->setShowQueryResult(true);
        $collector->addQuery(new QueryExecuted(
            'SELECT * FROM users WHERE id = ?',
            [1],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertNotNull($statement['explain']);
            $this->assertContains('result', $statement['explain']['modes']);
        });
    }

    public function testResultModeForWithQuery(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->setShowQueryResult(true);
        $collector->addQuery(new QueryExecuted(
            'WITH cte AS (SELECT 1) SELECT * FROM cte',
            [],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertNotNull($statement['explain']);
            $this->assertContains('result', $statement['explain']['modes']);
        });
    }

    public function testResultModeExcludedForNonSelectQuery(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->setShowQueryResult(true);
        $collector->addQuery(new QueryExecuted(
            'INSERT INTO users (name) VALUES (?)',
            ['test'],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertNull($statement['explain'] ?? null);
        });
    }

    public function testResultModeExcludedWhenDisabled(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->setShowQueryResult(false);
        $collector->addQuery(new QueryExecuted(
            'SELECT * FROM users',
            [],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertNull($statement['explain'] ?? null);
        });
    }

    public function testExplainModeExcludedForSqlite(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->setExplainQuery(true);
        $collector->addQuery(new QueryExecuted(
            'SELECT * FROM users',
            [],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertNull($statement['explain'] ?? null);
        });
    }

    public function testExplainModeExcludedWhenBindingsNull(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->setExplainQuery(true);
        $collector->setLimits(0, null);
        $collector->addQuery(new QueryExecuted(
            'SELECT * FROM users WHERE id = ?',
            [1],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertNull($statement['explain'] ?? null);
        });
    }

    public function testExplainModeExcludedForNonSelectQuery(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $collector->setExplainQuery(true);
        $collector->addQuery(new QueryExecuted(
            'UPDATE users SET name = ?',
            ['test'],
            0,
            $this->app['db']->connection(),
        ));

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertNull($statement['explain'] ?? null);
        });
    }

    public function testFindingCorrectPathForView()
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');

        view('query')
            ->with('db', $this->app['db']->connection())
            ->with('collector', $collector)
            ->render();

        tap(Arr::first($collector->collect()['statements']), function (array $statement) {
            $this->assertEquals(
                "SELECT a FROM b WHERE c = '$10' AND d = '$2y$10_DUMMY_BCRYPT_HASH' AND e = '\$_$\$_$$\$_$2_$3'",
                $statement['sql'],
            );

            $this->assertTrue(@file_exists($statement['backtrace'][1]->file));
            $this->assertEquals(
                realpath(__DIR__ . '/../resources/views/query.blade.php'),
                realpath($statement['backtrace'][1]->file),
            );
        });
    }

    public function testNullLimitsKeepBindingsAndQueriesPastTheDefaults(): void
    {
        config([
            'debugbar.options.db.soft_limit' => null,
            'debugbar.options.db.hard_limit' => null,
            'debugbar.options.db.backtrace' => false,
        ]);

        $collector = $this->syntheticQueryCollector(510);
        $collection = $collector->collect();
        $queries = $this->queryStatements($collection);
        $info = $this->infoStatements($collection);

        static::assertCount(510, $queries);
        static::assertSame([101], $queries[100]['params']);
        static::assertSame([510], $queries[509]['params']);
        static::assertSame([], $info);

        $repeated = $collector->collect();
        static::assertCount(510, $this->queryStatements($repeated));
        static::assertSame([], $this->infoStatements($repeated));
    }

    public function testNullSoftLimitKeepsTheDefaultHardLimit(): void
    {
        config([
            'debugbar.options.db' => ['soft_limit' => null, 'backtrace' => false],
        ]);

        $collection = $this->collectSyntheticQueries(510);
        $queries = $this->queryStatements($collection);
        $info = $this->infoStatements($collection);

        static::assertCount(500, $queries);
        static::assertSame([101], $queries[100]['params']);
        static::assertSame([500], $queries[499]['params']);
        static::assertCount(2, $info);
        static::assertStringContainsString('Query hard limit for Debugbar is reached after 500 queries', $info[0]['sql']);
    }

    public function testNullHardLimitKeepsTheDefaultSoftLimit(): void
    {
        config([
            'debugbar.options.db' => ['hard_limit' => null, 'backtrace' => false],
        ]);

        $collection = $this->collectSyntheticQueries(510);
        $queries = $this->queryStatements($collection);
        $info = $this->infoStatements($collection);

        static::assertCount(510, $queries);
        static::assertSame([100], $queries[99]['params']);
        static::assertSame([], $queries[100]['params']);
        static::assertSame([], $queries[509]['params']);
        static::assertCount(1, $info);
        static::assertStringContainsString('Query soft limit for Debugbar is reached after 100 queries', $info[0]['sql']);
    }

    public function testOmittedLimitsKeepTheDefaults(): void
    {
        config([
            'debugbar.options.db' => ['backtrace' => false],
        ]);

        $collection = $this->collectSyntheticQueries(510);
        $queries = $this->queryStatements($collection);
        $info = $this->infoStatements($collection);

        static::assertCount(500, $queries);
        static::assertSame([], $queries[100]['params']);
        static::assertCount(2, $info);
        static::assertStringContainsString('Query soft and hard limit for Debugbar are reached', $info[0]['sql']);
    }

    private function syntheticQueryCollector(int $count): QueryCollector
    {
        $connection = $this->app['db']->connection();
        debugbar()->boot();

        /** @var QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');

        for ($i = 1; $i <= $count; $i++) {
            $collector->addQuery(new QueryExecuted(
                'SELECT * FROM users WHERE id = ?',
                [$i],
                0,
                $connection,
            ));
        }

        return $collector;
    }

    private function collectSyntheticQueries(int $count): array
    {
        return $this->syntheticQueryCollector($count)->collect();
    }

    private function queryStatements(array $collection): array
    {
        return array_values(array_filter(
            $collection['statements'],
            static fn(array $statement): bool => $statement['type'] === 'query',
        ));
    }

    private function infoStatements(array $collection): array
    {
        return array_values(array_filter(
            $collection['statements'],
            static fn(array $statement): bool => $statement['type'] === 'info',
        ));
    }

    public function testFailedQueriesAreCountedAsExecutedAndFailed(): void
    {
        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\QueryCollector $collector */
        $collector = debugbar()->getCollector('queries');
        $connection = $this->app['db']->connection();
        $collector->addQuery(new QueryExecuted('SELECT 1', [], 0, $connection));
        $collector->addFailedQuery(new QueryException(
            $connection->getName(),
            'SELECT * FROM missing_table',
            [],
            new \Exception('no such table: missing_table'),
        ));

        tap($collector->collect(), function (array $collection) {
            $this->assertCount(2, $collection['statements']);
            $this->assertSame(2, $collection['nb_statements']);
            $this->assertSame(2, $collection['nb_visible_statements']);
            $this->assertSame(0, $collection['nb_excluded_statements']);
            $this->assertSame(1, $collection['nb_failed_statements']);
        });
    }
}
