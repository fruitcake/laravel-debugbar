<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\DataCollector;

use DebugBar\DataCollector\AssetProvider;
use DebugBar\DataCollector\DataCollector;
use DebugBar\DataCollector\HasTimeDataCollector;
use DebugBar\DataCollector\Renderable;
use DebugBar\DataCollector\Resettable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Str;
use Throwable;

/**
 * Collects sent notifications and emails.
 */
class NotificationCollector extends DataCollector implements Renderable, Resettable, AssetProvider
{
    use HasTimeDataCollector;

    /** @var array<int, array<string, mixed>> */
    protected array $entries = [];

    /** @var array<string, int> Entry indexes of notifications still being sent */
    protected array $pendingNotifications = [];

    /** @var array<int, int> Entry indexes of standalone emails still being sent */
    protected array $pendingMails = [];

    public function sendingMessage(MessageSending $event): void
    {
        $message = $event->message;

        $mail = [
            'subject' => $message->getSubject(),
            'from' => $this->addresses($message->getFrom()),
            'to' => $this->addresses($message->getTo()),
            'cc' => $this->addresses($message->getCc()),
            'bcc' => $this->addresses($message->getBcc()),
            'reply_to' => $this->addresses($message->getReplyTo()),
            'mailable' => $event->data['__laravel_mailable'] ?? null,
            'body' => $message->getTextBody() ?: $message->getHtmlBody(),
        ];

        // An email produced by the mail channel belongs to its notification entry
        $index = $this->pendingMailNotification($event->data);

        if ($index !== null) {
            $this->entries[$index]['params'] = array_merge($this->entries[$index]['params'], $mail);

            return;
        }

        $this->pendingMails[] = $this->addEntry($mail['subject'] ?: '(no subject)', 'mail', $mail);
    }

    public function sentMessage(MessageSent $event): void
    {
        // Notification emails are closed by the NotificationSent event
        if ($this->pendingMailNotification($event->data) !== null) {
            return;
        }

        $index = array_pop($this->pendingMails);

        if ($index !== null) {
            $this->finish($index, 'sent');
        }
    }

    public function sendingNotification(NotificationSending $event): void
    {
        $this->pendingNotifications[$this->key($event)] = $this->addEntry(
            get_class($event->notification),
            $event->channel,
            [
                'notification_id' => $event->notification->id,
                'notifiable' => $this->describeNotifiable($event->notifiable),
                'notification' => $event->notification,
            ],
        );
    }

    public function sentNotification(NotificationSent $event): void
    {
        $this->closeNotification($event, 'sent', ['response' => $event->response]);
    }

    public function failedNotification(NotificationFailed $event): void
    {
        $this->closeNotification($event, 'failed', ['error' => $event->data]);
    }

    public function reset(): void
    {
        $this->entries = [];
        $this->pendingNotifications = [];
        $this->pendingMails = [];
    }

    public function collect(): array
    {
        $formatter = $this->getDataFormatter();
        $templates = [];
        $total = 0.0;

        foreach ($this->entries as $entry) {
            $total += $entry['duration'] ?? 0;
            $params = array_filter($entry['params'], fn($value) => $value !== null && $value !== []);
            $params = ['status' => $entry['status']] + $params;

            $templates[] = [
                'name' => $entry['name'],
                'type' => $entry['channel'] . ($entry['status'] === 'sent' ? '' : " ({$entry['status']})"),
                'render_time_str' => isset($entry['duration']) ? $formatter->formatDuration($entry['duration']) : null,
                // With the HTML formatter these values are escaped here and inserted as HTML by the widget
                'params' => array_map(fn($value) => $formatter->formatVar($value), $params),
                'params_html' => $this->isHtmlVarDumperUsed(),
                'param_count' => count($params),
            ];
        }

        return [
            'count' => count($templates),
            'nb_templates' => count($templates),
            'sentence' => 'notifications and emails',
            'accumulated_render_time_str' => $formatter->formatDuration($total),
            'templates' => $templates,
        ];
    }

    public function getName(): string
    {
        return 'notifications';
    }

    public function getWidgets(): array
    {
        return [
            'notifications' => [
                'icon' => 'inbox',
                'widget' => 'PhpDebugBar.Widgets.TemplatesWidget',
                'map' => 'notifications',
                'default' => '{}',
            ],
            'notifications:badge' => [
                'map' => 'notifications.count',
                'default' => 0,
            ],
        ];
    }

    public function getAssets(): array
    {
        return [
            'css' => 'widgets/templates/widget.css',
            'js' => 'widgets/templates/widget.js',
        ];
    }

    protected function addEntry(string $name, string $channel, array $params): int
    {
        $this->entries[] = [
            'name' => $name,
            'channel' => $channel,
            'status' => 'sending',
            'start' => microtime(true),
            'duration' => null,
            'params' => $params,
        ];

        return array_key_last($this->entries);
    }

    protected function finish(int $index, string $status): void
    {
        $end = microtime(true);
        $entry = $this->entries[$index];

        $this->entries[$index]['status'] = $status;
        $this->entries[$index]['duration'] = $end - $entry['start'];

        if ($this->hasTimeDataCollector()) {
            $this->addTimeMeasure("{$entry['channel']}: {$entry['name']}", $entry['start'], $end);
        }
    }

    protected function closeNotification(NotificationSent|NotificationFailed $event, string $status, array $params): void
    {
        $key = $this->key($event);
        $index = $this->pendingNotifications[$key] ?? null;

        if ($index === null) {
            return;
        }

        unset($this->pendingNotifications[$key]);

        $content = $this->resolveContent($event);

        $this->entries[$index]['params'] = array_merge($this->entries[$index]['params'], ['content' => $content], $params);
        $this->finish($index, $status);
    }

    protected function key(object $event): string
    {
        return spl_object_id($event->notification) . '|' . spl_object_id($event->notifiable) . '|' . $event->channel;
    }

    /**
     * Find the mail notification that is currently sending the given message.
     */
    protected function pendingMailNotification(array $data): ?int
    {
        $id = $data['__laravel_notification_id'] ?? null;

        foreach (array_reverse($this->pendingNotifications) as $index) {
            $entry = $this->entries[$index];

            // No id means toMail() returned a Mailable
            if ($entry['channel'] === 'mail' && ($id === null || $entry['params']['notification_id'] === $id)) {
                return $index;
            }
        }

        return null;
    }

    /**
     * Build the channel payload. Mail is skipped because it is captured from the mail events.
     */
    protected function resolveContent(NotificationSent|NotificationFailed $event): mixed
    {
        if ($event->channel === 'mail') {
            return null;
        }

        $method = 'to' . Str::studly($event->channel);

        if (in_array($event->channel, ['database', 'broadcast'], true) && ! method_exists($event->notification, $method)) {
            $method = 'toArray';
        }

        if (! method_exists($event->notification, $method)) {
            return null;
        }

        try {
            $content = $event->notification->{$method}($event->notifiable);
        } catch (Throwable $e) {
            return "Unable to resolve content: {$e->getMessage()}";
        }

        return $content instanceof Arrayable ? $content->toArray() : $content;
    }

    protected function describeNotifiable(object $notifiable): mixed
    {
        if ($notifiable instanceof AnonymousNotifiable) {
            return $notifiable->routes;
        }

        // Read raw attributes to avoid exceptions with Eloquent strict mode
        if (method_exists($notifiable, 'getAttributes')) {
            $attributes = $notifiable->getAttributes();
            $label = $attributes['email'] ?? $attributes['name'] ?? $attributes[$notifiable->getKeyName()] ?? '?';

            return get_class($notifiable) . ": {$label}";
        }

        return get_class($notifiable);
    }

    /**
     * @param \Symfony\Component\Mime\Address[] $addresses
     * @return string[]
     */
    protected function addresses(array $addresses): array
    {
        return array_map(fn($address) => $address->toString(), $addresses);
    }
}
