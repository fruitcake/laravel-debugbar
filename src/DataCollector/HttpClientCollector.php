<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\DataCollector;

use DebugBar\DataCollector\HttpCollector;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Client\Events\ConnectionFailed;
use Illuminate\Http\Client\Events\ResponseReceived;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Str;

class HttpClientCollector extends HttpCollector
{
    /** Larger response bodies are not decoded */
    protected int $maxBodySize = 1024 * 1024;

    public function addEvent(ResponseReceived|ConnectionFailed $event): void
    {
        $headers =  $this->hideMaskedValues($event->request->headers());

        if ($event->request->isMultipart()) {
            $requestData = '[MULTIPART]';
        } else {
            $requestData = $this->hideMaskedValues($event->request->data());
        }

        $status = null;
        $duration = null;
        $details = [
            'request_data' => $requestData,
            'request_headers' => $headers,
        ];

        if ($event instanceof ResponseReceived) {
            $status = $event->response->status();
            $duration = $event->response->transferStats?->getTransferTime();
            $details['response'] = $this->parseResponse($event->response);
            $details['response_headers'] = $this->hideMaskedValues($event->response->headers());
        }

        // @phpstan-ignore-next-line because exception might not be set in Laravel 10
        if ($event instanceof ConnectionFailed && isset($event->exception)) {
            $details['exception'] = $event->exception;
        }

        $this->addRequest(
            $event->request->method(),
            $event->request->url(),
            $status,
            $duration,
            $details
        );
    }

    protected function parseResponse(Response $response): string|array
    {
        if ($response->redirect()) {
            return 'Redirect: ' . $response->header('Location');
        }

        // Check if stream
        $stream = $response->toPsrResponse()->getBody();
        if (! $stream->isSeekable()) {
            return '[STREAM]';
        }

        // Don't read the whole body, a large download might not fit in memory
        $stream->rewind();
        $content = Utils::copyToString($stream, $this->maxBodySize + 1);
        $stream->rewind();

        if ($content === '') {
            return '[EMPTY]';
        }

        // Incomplete JSON can't be decoded, so the masked keys would be visible
        if (strlen($content) > $this->maxBodySize && $this->looksLikeJson($response, $content)) {
            return '[JSON ' . $this->getDataFormatter()->formatBytes($stream->getSize()) . ']';
        }

        $json = json_decode($content, true);
        if ($json) {
            return $json;
        }

        return Str::limit($content, 1024);
    }

    protected function looksLikeJson(Response $response, string $content): bool
    {
        return str_contains(strtolower($response->header('Content-Type')), 'json')
            || in_array(substr(ltrim($content), 0, 1), ['{', '['], true);
    }
}
