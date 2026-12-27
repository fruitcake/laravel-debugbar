<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Support\Octane;

use Fruitcake\LaravelDebugbar\LaravelDebugbar;
use Fruitcake\LaravelDebugbar\DataCollector\ModelsCollector;
use Fruitcake\LaravelDebugbar\Support\ModelStrictMode;
use Illuminate\Http\Request;
use Laravel\Octane\Events\RequestReceived;

class ResetDebugbar
{
    /**
     * Handle the event.
     *
     */
    public function handle(RequestReceived $event): void
    {
        if (! $event->sandbox->resolved(LaravelDebugbar::class)) {
            return;
        }

        with($event->sandbox->make(LaravelDebugbar::class), function (LaravelDebugbar $debugbar) use ($event): void {
            $debugbar->setApplication($event->sandbox);
            $debugbar->setRequest($event->request);
            $debugbar->reset();

            if ($debugbar->isEnabled() && !$debugbar->requestIsExcluded($event->request)) {
                $debugbar->boot();
            }

            $this->applyStrictMode($debugbar, $event->request);

            if ($requestStartTime = $event->request->server->get('REQUEST_TIME_FLOAT')) {
                $debugbar->getTimeCollector()->setRequestStartTime((float) $requestStartTime);
            }
            $debugbar->startMeasure('application', 'Application', 'time');
        });
    }

    /**
     * The Model settings are static, so apply the toggle cookie of this request or restore the app defaults
     */
    protected function applyStrictMode(LaravelDebugbar $debugbar, Request $request): void
    {
        if (!config('debugbar.options.models.strict_mode_toggle', false)) {
            return;
        }

        $overrides = [];
        if ($debugbar->isEnabled() && $debugbar->shouldCollect('models') && !$debugbar->requestIsExcluded($request)) {
            $overrides = ModelStrictMode::overridesFromCookie($request->cookie(ModelStrictMode::COOKIE));
        }

        ModelStrictMode::apply($overrides);

        if ($debugbar->hasCollector('models')) {
            $collector = $debugbar->getCollector('models');
            if ($collector instanceof ModelsCollector) {
                $collector->setStrictModeOverrides($overrides);
            }
        }
    }
}
