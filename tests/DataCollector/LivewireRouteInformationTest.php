<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\DataCollector\RequestCollector;
use Fruitcake\LaravelDebugbar\DataCollector\RouteCollector;
use Fruitcake\LaravelDebugbar\ServiceProvider;
use Fruitcake\LaravelDebugbar\Tests\DataCollector\Livewire\ComponentWithoutRender;
use Fruitcake\LaravelDebugbar\Tests\DataCollector\Livewire\DummyComponent;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;
use PHPUnit\Framework\Attributes\DataProvider;

class LivewireRouteInformationTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [ServiceProvider::class, LivewireServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('debugbar.collectors.route', true);

        parent::getEnvironmentSetUp($app);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Livewire::component('dummy-component', DummyComponent::class);

        debugbar()->boot();
    }

    public static function livewirePayloads(): array
    {
        return [
            'call' => [[], [['method' => 'increment', 'params' => []]], 'increment'],
            'update and call' => [['counter' => 5], [['method' => 'increment', 'params' => []]], 'increment'],
            'update with a method name as value' => [['title' => 'increment'], [], null],
            'magic action' => [[], [['method' => '$refresh', 'params' => []]], null],
        ];
    }

    #[DataProvider('livewirePayloads')]
    public function testRouteCollectorLinksTheCalledLivewireMethod(array $updates, array $calls, ?string $method): void
    {
        $this->postLivewireUpdate($updates, $calls);

        $collected = debugbar()->getCollector('route')->collect();

        static::assertStringEndsWith($this->expectedFile($method), $collected['file']['value']);
    }

    #[DataProvider('livewirePayloads')]
    public function testRequestCollectorLinksTheCalledLivewireMethod(array $updates, array $calls, ?string $method): void
    {
        $this->postLivewireUpdate($updates, $calls);

        $route = request()->route();
        $collected = (function () use ($route): array {
            $this->request = request();

            return $this->getRouteInformation($route);
        })->call(new RequestCollector(request()));

        static::assertStringEndsWith($this->expectedFile($method), $collected['file']);
    }

    public function testPagesWithoutRenderMethodAreNotLinkedToLivewireItself(): void
    {
        $route = $this->app['router']->get('web/livewire', ComponentWithoutRender::class);

        foreach ([new RouteCollector(), new RequestCollector(request())] as $collector) {
            $collected = (fn(): array => $this->getRouteInformation($route))->call($collector);

            static::assertSame(ComponentWithoutRender::class, $collected['controller']);
            static::assertArrayNotHasKey('file', $collected);
        }
    }

    private function postLivewireUpdate(array $updates, array $calls): void
    {
        $this->withHeader('X-Livewire', 'true')->postJson('web/mw', [
            'components' => [[
                'snapshot' => json_encode(['data' => [], 'memo' => ['name' => 'dummy-component'], 'checksum' => '']),
                'updates' => $updates,
                'calls' => $calls,
            ]],
        ]);
    }

    /**
     * The method lines when an action of the component is called, otherwise the whole class
     */
    private function expectedFile(?string $method): string
    {
        $reflector = $method !== null
            ? new \ReflectionMethod(DummyComponent::class, $method)
            : new \ReflectionClass(DummyComponent::class);

        return sprintf('DummyComponent.php:%d-%d', $reflector->getStartLine(), $reflector->getEndLine());
    }
}
