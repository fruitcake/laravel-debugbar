<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class TimeCollectorTest extends TestCase
{
    protected function addWebRoutes(Router $router): void
    {
        parent::addWebRoutes($router);

        $router->fallback(fn() => 'Fallback')->name('fallback');
        $router->get('web/respond-with-route', fn() => Route::respondWithRoute('fallback'));
        $router->get('web/sub-request', fn() => new class implements Responsable {
            public function toResponse($request): Response
            {
                return app('router')->dispatch(Request::create('web/plain'));
            }
        });
    }

    public function testItMeasuresRoutingAndPreparingResponse(): void
    {
        debugbar()->enable();

        // Dispatch directly, because collecting the data also stops the running measures
        Route::dispatch(Request::create('web/plain'));

        static::assertSame(['Routing', 'Preparing Response', 'Preparing Response'], $this->getMeasureLabels());
    }

    public function testItAllowsRespondingWithAnotherRoute(): void
    {
        debugbar()->enable();

        $this->get('web/respond-with-route')->assertOk()->assertSee('Fallback');

        // The second route is matched without a Routing event
        static::assertSame(1, array_count_values($this->getMeasureLabels())['Routing']);
    }

    public function testItAllowsSubRequestsWhilePreparingTheResponse(): void
    {
        debugbar()->enable();

        $this->get('web/sub-request')->assertOk()->assertSee('PONG');
    }

    private function getMeasureLabels(): array
    {
        return array_column(debugbar()->getTimeCollector()->getMeasures(), 'label');
    }
}
