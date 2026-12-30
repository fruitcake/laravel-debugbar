<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use Fruitcake\LaravelDebugbar\DataCollector\NotificationCollector 
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Notifications\Events\NotificationSent;

class NotificationCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(Dispatcher $events, array $options): void
    {
        $collector = new NotificationCollector();

        if ($options['timeline'] ?? true) {
            $collector->setTimeDataCollector($this->debugbar->getTimeCollector());
        }

        $this->addCollector($collector);

        $events->listen(MessageSending::class, [$collector, 'sendingMessage']);
        $events->listen(MessageSent::class, [$collector, 'sentMessage']);
        $events->listen(NotificationSending::class, [$collector, 'sendingNotification']);
        $events->listen(NotificationSent::class, [$collector, 'sentNotification']);
        $events->listen(NotificationFailed::class, [$collector, 'failedNotification']);
    }
}
