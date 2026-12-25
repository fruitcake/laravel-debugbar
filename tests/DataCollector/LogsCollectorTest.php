<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\DataCollector\LogsCollector;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Support\Facades\File;

class LogsCollectorTest extends TestCase
{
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
}
