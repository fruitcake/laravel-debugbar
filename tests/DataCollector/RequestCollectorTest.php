<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\LaravelDebugbar;
use Fruitcake\LaravelDebugbar\Tests\Mocks\MockInvokableController;
use Fruitcake\LaravelDebugbar\Tests\Mocks\RouteGroupBackedEnum;
use Fruitcake\LaravelDebugbar\Tests\Mocks\RouteGroupEnum;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class RequestCollectorTest extends TestCase
{
    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $app->resolving(LaravelDebugbar::class, function ($debugbar): void {
            $refObject = new \ReflectionObject($debugbar);
            $refProperty = $refObject->getProperty('enabled');
            $refProperty->setValue($debugbar, true);
        });
    }

    protected function setUp(): void
    {
        parent::setUp();
        debugbar()->boot();
    }

    #[DataProvider('groupAttributeData')]
    public function testItCollectsRouteWithGroupAttribute(mixed $attribute, ?string $expected): void
    {
        $this->app['router']->group(['group' => $attribute], function ($router): void {
            $router->get('web/group-attribute', function () {
                return '<html><head></head><body>Pong</body></html>';
            });
        });

        // Testbench runs in the CLI; a real web request has runningInConsole() false.
        (new \ReflectionProperty($this->app, 'isRunningInConsole'))->setValue($this->app, false);

        $response = $this->get('web/group-attribute');

        static::assertSame(200, $response->getStatusCode());
        static::assertStringNotContainsString('addDataSet(,', $response->getContent());
        static::assertMatchesRegularExpression('/addDataSet\(\{/', $response->getContent());

        $collected = debugbar()->getCollector('request')->collect();
        $json = json_encode($collected);

        static::assertArrayHasKey('group', $collected['data']);
        static::assertNotFalse($json, 'Request collector data must be JSON-serializable: ' . json_last_error_msg());
        if ($expected !== null) {
            static::assertStringContainsString($expected, $json);
        }
    }

    public function testItFormatsClosureMiddleware(): void
    {
        $this->app['router']->group(['middleware' => [function ($request, $next) {
            return $next($request);
        }]], function ($router): void {
            $router->get('web/closure-middleware', function () {
                return '<html><head></head><body>Pong</body></html>';
            });
        });

        (new \ReflectionProperty($this->app, 'isRunningInConsole'))->setValue($this->app, false);

        $this->get('web/closure-middleware');

        $collected = debugbar()->getCollector('request')->collect();

        static::assertNotFalse(json_encode($collected), 'Request collector data must be JSON-serializable: ' . json_last_error_msg());
        static::assertSame(['_vd'], array_keys($collected['data']['middleware'][0]));
    }

    public function testItCollectsWithInvokableControllerHandler(): void
    {
        $this->app['router']->get('web/invoke', MockInvokableController::class);

        (new \ReflectionProperty($this->app, 'isRunningInConsole'))->setValue($this->app, false);

        $this->get('web/invoke');

        $collected = debugbar()->getCollector('request')->collect()['data'];

        static::assertStringContainsString('MockInvokableController.php:9-12', $collected['file']['value']);
        static::assertSame(MockInvokableController::class . '@__invoke', $collected['controller']['value']);
    }

    public static function groupAttributeData(): array
    {
        return [
            'unit enum' => [RouteGroupEnum::ADMINISTRATION, 'ADMINISTRATION'],
            'unit enum in array' => [[RouteGroupEnum::ADMINISTRATION], 'ADMINISTRATION'],
            'backed enum' => [RouteGroupBackedEnum::ADMINISTRATION, 'admin'],
            'object' => [new \stdClass(), null],
        ];
    }
}
