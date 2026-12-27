<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use Fruitcake\LaravelDebugbar\DataCollector\RequestCollector;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Http\Request;
use Illuminate\Routing\Events\ResponsePrepared;

class RequestCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(Dispatcher $events, Request $request, array $options): void
    {
        $requestCollector = new RequestCollector($request);
        $requestCollector->addMaskedKeys(static::getMaskedKeys($options));

        $this->addCollector($requestCollector);

        $events->listen(ResponsePrepared::class, fn(ResponsePrepared $e) => $requestCollector->setResponse($e->response));
    }

    /**
     * Get the keys to mask in the request and session data
     */
    public static function getMaskedKeys(array $options): array
    {
        $sessionHiddens = (array) config('debugbar.options.session.hiddens', []);
        $sessionMasked = (array) config('debugbar.options.session.masked', []);

        // Legacy hidden values, using array path
        $hiddens = array_map(function ($value): mixed {
            if (str_contains($value, '.')) {
                return substr($value, strrpos($value, '.') + 1);
            }
            return $value;
        }, array_merge((array) ($options['hiddens'] ?? []), $sessionHiddens));

        $masked = array_merge((array) ($options['masked'] ?? []), $sessionMasked);

        return array_merge($hiddens, $masked);
    }
}
