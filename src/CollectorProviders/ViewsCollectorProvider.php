<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use Fruitcake\LaravelDebugbar\DataCollector\ViewCollector;
use Illuminate\Contracts\Events\Dispatcher;

class ViewsCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(Dispatcher $events, array $options): void
    {
        $collectData = $options['data'] ?? false;
        $excludePaths = $options['exclude_paths'] ?? [];
        $group = $options['group'] ?? true;
        if (!is_bool($group)) {
            // A disabled option from the .env is cast to 0 in published configs
            $group = (int) $group ?: false;
        }

        $viewCollector = new ViewCollector($collectData, $excludePaths, $group);

        if (($options['timeline'] ?? true) && !($options['timeline_duration'] ?? false)) {
            $timeCollector = $this->debugbar->getTimeCollector();
            $viewCollector->setTimeDataCollector($timeCollector);
        }

        $this->addCollector($viewCollector);
        $events->listen(
            'composing:*',
            function ($event, $params) use ($viewCollector): void {
                $viewCollector->addView($params[0]);
            },
        );
    }
}
