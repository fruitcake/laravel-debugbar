<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use Fruitcake\LaravelDebugbar\DataCollector\ModelsCollector;
use Fruitcake\LaravelDebugbar\Support\ModelStrictMode;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Http\Request;

class ModelsCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(Request $request, Dispatcher $events, array $options): void
    {
        $strictModeToggle = (bool) ($options['strict_mode_toggle'] ?? false);
        $overrides = $strictModeToggle
            ? ModelStrictMode::overridesFromCookie($request->cookie(ModelStrictMode::COOKIE))
            : [];

        $modelsCollector = new ModelsCollector($strictModeToggle, $overrides);
        $this->addCollector($modelsCollector);

        $eventList = ['retrieved', 'created', 'updated', 'deleted'];
        $modelsCollector->setKeyMap(array_combine($eventList, array_map('ucfirst', $eventList)));
        $modelsCollector->collectCountSummary(true);
        foreach ($eventList as $event) {
            $events->listen("eloquent.{$event}: *", function ($event, $models) use ($modelsCollector): void {
                $event = explode(': ', $event);
                $count = count(array_filter($models));
                $modelsCollector->countClass($event[1], $count, explode('.', $event[0])[1]);
            });
        }
    }
}
