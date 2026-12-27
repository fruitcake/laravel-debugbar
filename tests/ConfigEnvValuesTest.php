<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests;

use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Only true, false, null and empty are converted by env(), other values are strings.
 */
class ConfigEnvValuesTest extends TestCase
{
    protected function tearDown(): void
    {
        if (config('debugbar.error_handler')) {
            restore_error_handler();
        }

        parent::tearDown();
    }

    public static function stringValueProvider(): array
    {
        $collectors = ['events', 'auth', 'config', 'session', 'route', 'db'];

        return [
            'collectors' => [array_fill_keys(array_map(fn($name) => 'collectors.' . $name, $collectors), '1')],
            'renderer' => [array_fill_keys([
                'hide_empty_tabs', 'include_vendors', 'capture_ajax', 'defer_datasets', 'use_dist_files',
                'ajax_handler_auto_show', 'ajax_handler_enable_tab', 'capture_streamed',
            ], '1')],
            'db' => [[
                'options.db.only_slow_queries' => '0',
                'options.db.slow_threshold' => '100',
                'options.db.soft_limit' => '10',
                'options.db.hard_limit' => '20',
                'options.db.duration_background' => '1',
                'options.db.explain' => '1',
                'options.db.show_query_result' => '1',
            ]],
            'options' => [[
                'collectors.auth' => true,
                'collectors.events' => true,
                'options.auth.show_name' => '1',
                'options.auth.show_guards' => '1',
                'options.events.data' => '1',
                'options.events.listeners' => '1',
                'options.cache.values' => '1',
                'options.ai.values' => '1',
                'options.memory.precision' => '2',
            ]],
            'numeric error level' => [['error_handler' => '1', 'error_level' => '8191']],
            'invalid error level' => [['error_handler' => '1', 'error_level' => 'E_ALL & ~E_DEPRECATED']],
        ];
    }

    #[DataProvider('stringValueProvider')]
    public function testStringValuesAreAccepted(array $values): void
    {
        foreach ($values as $key => $value) {
            config(['debugbar.' . $key => $value]);
        }
        debugbar()->enable();

        $response = $this->get('web/html')->assertOk();

        static::assertStringContainsString('Laravel Debugbar Widget', $response->getContent());
        static::assertSame([], array_column(debugbar()->getData()['exceptions']['exceptions'], 'message'));
    }

    public function testZeroDisablesACollector(): void
    {
        config(['debugbar.collectors.db' => '0']);
        debugbar()->enable();

        static::assertFalse(debugbar()->hasCollector('queries'));
    }

    public static function storageOpenProvider(): array
    {
        return [
            ['1', '8.8.8.8', true],
            ['0', '127.0.0.1', false],
            ['off', '127.0.0.1', false],
            ['', '127.0.0.1', true],
            ['', '8.8.8.8', false],
            ['invalid', '8.8.8.8', false],
        ];
    }

    #[DataProvider('storageOpenProvider')]
    public function testStorageOpenAcceptsStringValues(string $value, string $ip, bool $open): void
    {
        config(['debugbar.storage.open' => $value]);
        debugbar()->enable();

        static::assertSame($open, debugbar()->isStorageOpen(Request::create('/', server: ['REMOTE_ADDR' => $ip])));
    }
}
