<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\DataCollector\LogsCollector;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Support\Facades\File;

class LogsCollectorTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dir = sys_get_temp_dir() . '/debugbar-logs-' . getmypid() . '-' . uniqid();
        File::ensureDirectoryExists($this->dir);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);

        parent::tearDown();
    }

    private function writeLogFile(string $entries): string
    {
        $path = $this->dir . '/laravel.log';
        File::put($path, $entries);

        return $path;
    }

    public function testLevelIsReadFromTheEntryHeader(): void
    {
        $collector = new LogsCollector('/does/not/exist.log');

        $file = "[2026-01-01 10:00:00] local.ERROR: View [partials.alert] not found.\n"
            . "#0 /app/routes/web.php(12): view('partials.alert')\n"
            . "[2026-01-01 10:00:01] local.INFO: User logged in\n";

        $logs = $collector->getLogs($file);

        static::assertCount(2, $logs);
        static::assertSame('error', $logs[0]['level']);
        static::assertStringStartsWith('[2026-01-01 10:00:00] local.ERROR:', $logs[0]['header']);
        static::assertSame('info', $logs[1]['level']);
    }

    public function testChannelsWithSpacesAndOtherSeparatorsAreRead(): void
    {
        $collector = new LogsCollector('/does/not/exist.log');

        $file = "[2026-01-01 10:00:00] Billing API.ERROR: failed\n"
            . "#0 /app/Jobs/Sync.php(40): logger.debug\n"
            . "[2026-01-01 10:00:01] my.app.WARNING | disk almost full\n";

        $logs = $collector->getLogs($file);

        static::assertSame(['error', 'warning'], array_column($logs, 'level'));
    }

    public function testTextBeforeTheFirstEntryIsNotAddedToIt(): void
    {
        $collector = new LogsCollector('/does/not/exist.log');

        $file = "#12 {main}\n"
            . "\"}\n"
            . "[2026-01-01 10:00:00] local.WARNING: Disk almost full\n";

        $logs = $collector->getLogs($file);

        static::assertCount(1, $logs);
        static::assertSame('warning', $logs[0]['level']);
        static::assertSame('', $logs[0]['stack']);
    }

    public function testLaravelLogIsReadWhenNoFileIsConfigured(): void
    {
        $dir = sys_get_temp_dir() . '/debugbar-logs-' . getmypid();
        $this->app->useStoragePath($dir);
        File::ensureDirectoryExists($dir . '/logs');
        File::put($dir . '/logs/laravel.log', "[2026-01-01 10:00:00] local.ERROR: boom\n");

        config(['debugbar.collectors.logs' => true, 'debugbar.options.logs.file' => null]);
        debugbar()->enable();
        $messages = debugbar()->getCollector('logs')->collect()['messages'];
        File::deleteDirectory($dir);

        static::assertSame(['[2026-01-01 10:00:00] local.ERROR: boom'], array_column($messages, 'message'));
    }

    public function testPathThatIsNotAFileIsSkipped(): void
    {
        $collector = new LogsCollector(sys_get_temp_dir());

        static::assertSame([], $collector->collect()['messages']);
    }

    public function testRepeatedCollectKeepsLogEntriesStable(): void
    {
        $file = $this->writeLogFile(
            "[2026-01-01 10:00:00] local.INFO: first entry\n"
            . "[2026-01-01 10:00:01] local.ERROR: second entry\n"
        );
        $collector = new LogsCollector($file);

        $first = $collector->collect();
        $second = $collector->collect();
        File::append($file, "[2026-01-01 10:00:02] local.WARNING: third entry\n");
        $third = $collector->collect();

        static::assertSame(2, $first['count']);
        static::assertSame(2, $second['count'], 'Second collect() must not duplicate log entries');
        static::assertSame($first['messages'], $second['messages']);
        static::assertSame(3, $third['count']);
        static::assertCount(3, array_unique(array_column($third['messages'], 'message')));
    }

    public function testRepeatedDebugbarCollectKeepsLogsDataStable(): void
    {
        $file = $this->writeLogFile(
            "[2026-01-01 10:00:00] local.INFO: first entry\n"
            . "[2026-01-01 10:00:01] local.ERROR: second entry\n"
        );
        config([
            'debugbar.collectors.logs' => true,
            'debugbar.options.logs.file' => $file,
            'debugbar.storage.path' => $this->dir . '/storage',
        ]);
        debugbar()->enable();

        $first = debugbar()->collect()['logs'];
        $second = debugbar()->collect()['logs'];

        static::assertSame(2, $first['count']);
        static::assertSame(2, $second['count'], 'Second debugbar()->collect() must not duplicate log entries');
        static::assertSame($first['messages'], $second['messages']);
    }

    public function testDirectlyAddedMessagesSurviveRepeatedCollect(): void
    {
        $file = $this->writeLogFile("[2026-01-01 10:00:00] local.INFO: first entry\n");
        $collector = new LogsCollector($file);
        $collector->addMessage('Direct message', 'info');

        $first = $collector->collect();
        $second = $collector->collect();

        static::assertSame(2, $first['count']);
        static::assertSame(2, $second['count']);
        static::assertSame($first['messages'], $second['messages']);
        static::assertContains('Direct message', array_column($second['messages'], 'message'));
    }
}
