<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests;

use Fruitcake\LaravelDebugbar\DataCollector\EventCollector;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\DataProvider;

class ConfigOptionsTest extends TestCase
{
    public static function routePrefixProvider(): array
    {
        return [
            'empty' => ['', 'web/html', true],
            'leading slash' => ['/_debugbar', 'web/html', true],
            'debugbar request' => ['/_debugbar', '_debugbar/assets?type=js', false],
        ];
    }

    #[DataProvider('routePrefixProvider')]
    public function testRoutePrefixOnlyExcludesDebugbarRequests(string $prefix, string $uri, bool $collected): void
    {
        config(['debugbar.route_prefix' => $prefix]);
        debugbar()->enable();

        $response = $this->get($uri)->assertOk();

        static::assertSame($collected, $response->headers->has('phpdebugbar-id'));
    }

    public function testListenersAreCollectedWithoutTheEventData(): void
    {
        Event::listen('my.event', fn() => null);
        $collector = new EventCollector(microtime(true));
        $collector->setCollectListeners(true);

        $collector->onWildcardEvent('my.event', ['private data']);

        $params = $collector->collect()['measures'][0]['params'];
        static::assertArrayHasKey('listeners', $params);
        static::assertStringNotContainsString('private data', json_encode($params));
    }

    public static function viewGroupProvider(): array
    {
        return [[false, 2], [0, 2], ['0', 2], [true, 1], [1, 1], ['50', 2]];
    }

    #[DataProvider('viewGroupProvider')]
    public function testViewGroupOption(bool|int|string $group, int $count): void
    {
        config(['debugbar.options.views.group' => $group]);
        debugbar()->enable();

        view('dashboard')->render();
        view('dashboard')->render();

        $templates = array_filter(
            debugbar()->getCollector('views')->collect()['templates'],
            fn(array $template): bool => str_contains($template['name'], 'dashboard')
        );
        static::assertCount($count, $templates);
    }

    public function testPdoStorageUsesThePrefixOfItsConnection(): void
    {
        config([
            'database.connections.debugbar' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => 'dbg_'],
            'debugbar.storage.driver' => 'pdo',
            'debugbar.storage.connection' => 'debugbar',
        ]);
        debugbar()->enable();

        static::assertSame('dbg_phpdebugbar', debugbar()->getStorage()->getTableName());
    }

    public function testRedirectWithoutStorageDoesNotAddTheDataToACookie(): void
    {
        config(['debugbar.storage.enabled' => false]);
        $this->app['router']->get('web/redirect', fn() => redirect('web/html'));
        debugbar()->enable();

        $response = $this->get('web/redirect')->assertRedirect();

        static::assertSame([], $response->headers->getCookies());
    }
}
