<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use Fruitcake\LaravelDebugbar\DataCollector\RedisCollector;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Redis\Events\CommandExecuted;
use Illuminate\Redis\Events\CommandFailed;
use Illuminate\Redis\RedisManager;

class RedisCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(Application $app, Request $request, Dispatcher $events, array $options): void
    {
        // Published configs from before this collector don't have the key, so keep it disabled for those
        if (!$this->debugbar->shouldCollect('redis', false)) {
            return;
        }

        $options += ['values' => true, 'limit' => 500, 'timeline' => false];

        $startTime = (float) $request->server('REQUEST_TIME_FLOAT');
        $collector = new RedisCollector($startTime, (bool) $options['values'], (int) $options['limit']);
        $this->addCollector($collector);

        if ($options['timeline']) {
            $collector->setTimeDataCollector($this->debugbar->getTimeCollector());
        }

        // Don't resolve Redis here, the application might not use it in this request
        $app->afterResolving('redis', fn(mixed $redis) => $this->enableEvents($redis, $events));
        if ($app->resolved('redis')) {
            $this->enableEvents($app->make('redis'), $events);
        }

        // CommandFailed is only dispatched since Laravel 12.45
        foreach ([CommandExecuted::class, CommandFailed::class] as $eventClass) {
            $events->listen($eventClass, function (CommandExecuted|CommandFailed $event) use ($collector): void {
                if ($this->debugbar->isEnabled()) {
                    $collector->addCommand($event);
                }
            });
        }
    }

    protected function enableEvents(mixed $redis, Dispatcher $events): void
    {
        if (!$redis instanceof RedisManager) {
            return;
        }

        $redis->enableEvents();

        // Connections that already exist did not get the event dispatcher
        foreach ($redis->connections() ?: [] as $connection) {
            $connection->setEventDispatcher($events);
        }
    }
}
