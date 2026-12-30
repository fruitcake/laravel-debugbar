<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use DebugBar\DataCollector\TimeDataCollector;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Events\PreparingResponse;
use Illuminate\Routing\Events\ResponsePrepared;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Routing\Events\Routing;

class TimeCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(Application $app, Request $request, Dispatcher $events, array $options): void
    {
        if ($this->hasCollector('time')) {
            /** @var TimeDataCollector $timeCollector */
            $timeCollector = $this->getCollector('time');
        } else {
            $timeCollector = $this->debugbar->getTimeCollector();
            $this->addCollector($timeCollector);
        }

        if ($options['memory_usage'] ?? false) {
            $timeCollector->showMemoryUsage();
        }

        $events->listen(Routing::class, fn() => $timeCollector->startMeasure('Routing', null, 'time'));
        $events->listen(RouteMatched::class, fn() => $this->stopStartedMeasure($timeCollector, 'Routing'));

        $events->listen(PreparingResponse::class, fn() => $timeCollector->startMeasure('Preparing Response', null, 'time'));
        $events->listen(ResponsePrepared::class, fn() => $this->stopStartedMeasure($timeCollector, 'Preparing Response'));
    }

    /**
     * The measure is not running when Route::respondWithRoute() matches another route,
     * or when a sub-request has already stopped it.
     */
    protected function stopStartedMeasure(TimeDataCollector $timeCollector, string $name): void
    {
        if ($timeCollector->hasStartedMeasure($name)) {
            $timeCollector->stopMeasure($name);
        }
    }
}
