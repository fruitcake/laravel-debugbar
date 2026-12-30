<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use DebugBar\DataFormatter\HtmlDataFormatter;
use Fruitcake\LaravelDebugbar\DataCollector\RouteCollector;
use Fruitcake\LaravelDebugbar\Tests\Mocks\MockInvokableController;
use Fruitcake\LaravelDebugbar\Tests\Mocks\RouteGroupBackedEnum;
use Fruitcake\LaravelDebugbar\Tests\Mocks\RouteGroupEnum;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use DebugBar\DataCollector\DataCollector;
use Illuminate\Routing\ViewController;
use PHPUnit\Framework\Attributes\DataProvider;

class RouteCollectorTest extends TestCase
{
    /** @var \Fruitcake\LaravelDebugbar\DataCollector\RouteCollector $collector */
    private DataCollector $routeCollector;
    protected function setUp(): void
    {
        parent::setUp();
        debugbar()->boot();

        $this->routeCollector = debugbar()->getCollector('route');
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('debugbar.collectors.route', true);

        parent::getEnvironmentSetUp($app);
    }

    public function testItCollectsRouteUri(): void
    {
        $this->get('web/html');
        static::assertSame('GET web/html', $this->routeCollector->collect()['uri']);

        $this->call('POST', 'web/mw');
        static::assertSame('POST web/mw', $this->routeCollector->collect()['uri']);
    }

    /**
     * @dataProvider controllerData
     */
    public function testItCollectsWithControllerHandler($controller, $file, $url): void
    {
        $this->get('web/show');

        $collected = $this->routeCollector->collect();

        static::assertNotEmpty($collected);
        static::assertArrayHasKey('file', $collected);
        static::assertArrayHasKey('controller', $collected);
        static::assertStringContainsString($file, $collected['file']['value']);
        static::assertStringContainsString($url, $collected['file']['xdebug_link']['url']);
        static::assertStringContainsString($controller, $collected['controller']['value']);
        static::assertStringContainsString($url, $collected['controller']['xdebug_link']['url']);
    }

    public function testItCollectsWithInvokableControllerHandler(): void
    {
        $this->app['router']->get('web/invoke', MockInvokableController::class);
        $this->get('web/invoke');

        $collected = $this->routeCollector->collect();

        static::assertStringContainsString('MockInvokableController.php:9-12', $collected['file']['value']);
        static::assertSame(MockInvokableController::class . '@__invoke', $collected['controller']['value']);
        static::assertSame($collected['file']['xdebug_link'], $collected['controller']['xdebug_link']);
    }

    public function testItDoesNotLinkInvokableControllersFromPackages(): void
    {
        $this->app['router']->view('web/about', 'dashboard');
        $this->get('web/about');

        $collected = $this->routeCollector->collect();

        static::assertSame('\\' . ViewController::class, $collected['controller']);
        static::assertArrayNotHasKey('file', $collected);
    }

    /**
     * @dataProvider viewComponentData
     */
    public function testItCollectsWithViewComponentHandler($controller, $file, $url): void
    {
        $this->get('web/view');

        $collected = $this->routeCollector->collect();

        static::assertStringContainsString($file, $collected['file']['value']);
        static::assertStringContainsString($url, $collected['file']['xdebug_link']['url']);
        static::assertStringContainsString($controller, $collected['controller']['value']);
        static::assertStringContainsString($url, $collected['controller']['xdebug_link']['url']);
    }

    /**
     * @dataProvider closureData
     */
    public function testItCollectsWithClosureHandler($file): void
    {
        RouteCollector::setDefaultDataFormatter(new HtmlDataFormatter());

        $this->get('web/html');

        $collected = $this->routeCollector->collect();

        static::assertNotEmpty($collected);
        static::assertArrayHasKey('uses', $collected);
        static::assertArrayHasKey('file', $collected);
        static::assertStringContainsString('Closure', $collected['uses']);
        static::assertStringContainsString($file, $collected['file']['value']);
    }

    public function testItCollectsMiddleware(): void
    {
        $this->call('POST', 'web/mw');

        $collected = $this->routeCollector->collect();

        static::assertNotEmpty($collected);
        static::assertArrayHasKey('middleware', $collected);
        static::assertStringContainsString('MockMiddleware', $collected['middleware']);
    }

    #[DataProvider('groupAttributeData')]
    public function testItCollectsRouteWithGroupAttribute(mixed $attribute, ?string $expected): void
    {
        $this->app['router']->group(['group' => $attribute], function ($router): void {
            $router->get('web/group-attribute', function () {
                return '<html><head></head><body>Pong</body></html>';
            });
        });

        $this->get('web/group-attribute');

        $collected = $this->routeCollector->collect();
        $json = json_encode($collected);

        static::assertArrayHasKey('group', $collected);
        static::assertNotFalse($json, 'Route collector data must be JSON-serializable: ' . json_last_error_msg());
        if ($expected !== null) {
            static::assertStringContainsString($expected, $json);
        }
    }

    public static function controllerData()
    {
        $filePath = rawurlencode(str_replace('\\', '/', realpath(__DIR__ . '/../Mocks/MockController.php')));
        return [['MockController@show',
            'MockController.php',
            sprintf('phpstorm://open?file=%s', $filePath),
        ]];
    }

    public static function viewComponentData()
    {
        $filePath = rawurlencode(str_replace('\\', '/', realpath(__DIR__ . '/../Mocks/MockViewComponent.php')));
        return [['MockViewComponent@render',
            'MockViewComponent.php',
            sprintf('phpstorm://open?file=%s', $filePath),
        ]];
    }

    public static function closureData()
    {
        return [['TestCase.php']];
    }

    public static function groupAttributeData()
    {
        return [
            'unit enum' => [RouteGroupEnum::ADMINISTRATION, 'ADMINISTRATION'],
            'unit enum in array' => [[RouteGroupEnum::ADMINISTRATION], 'ADMINISTRATION'],
            'backed enum' => [RouteGroupBackedEnum::ADMINISTRATION, 'admin'],
            'object' => [new \stdClass(), null],
        ];
    }
}
