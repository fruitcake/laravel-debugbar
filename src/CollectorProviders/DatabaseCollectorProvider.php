<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use Fruitcake\LaravelDebugbar\DataCollector\QueryCollector;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\View\ViewException;

class DatabaseCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(Dispatcher $events, Router $router, Request $request, ExceptionHandler $exceptionHandler, array $options): void
    {
        $queryCollector = new QueryCollector();
        if ($options['timeline'] ?? false) {
            $timeCollector = $this->debugbar->getTimeCollector();
            $queryCollector->setTimeDataCollector($timeCollector);
        }

        $options += ['soft_limit' => 100, 'hard_limit' => 500];
        $queryCollector->setLimits((int) $options['soft_limit'], (int) $options['hard_limit']);
        $queryCollector->setDurationBackground((bool) ($options['duration_background'] ?? true));

        $threshold = $options['slow_threshold'] ?? false;
        if ($threshold && !($options['only_slow_queries'] ?? true)) {
            $queryCollector->setSlowThreshold((float) $threshold);
        }

        if ($options['with_params'] ?? true) {
            $queryCollector->setRenderSqlWithParams(true);
        }

        if ($backtrace = ($options['backtrace'] ?? true)) {
            $queryCollector->setFindSource(is_bool($backtrace) ? $backtrace : (int) $backtrace, $router->getMiddleware());
        }

        if ($excludePaths = ($options['exclude_paths'] ?? [])) {
            $queryCollector->mergeExcludePaths($excludePaths);
        }

        if ($excludeBacktracePaths = ($options['backtrace_exclude_paths'] ?? [])) {
            $queryCollector->mergeBacktraceExcludePaths($excludeBacktracePaths);
        }

        if ($options['backtrace_editor_links'] ?? false) {
            $queryCollector->setBacktraceEditorLinks(true);
        }

        // Check the storage access when collecting, because the middleware (eg. TrustProxies) has not run yet
        $isStorageOpen = fn(): bool => $this->debugbar->isStorageOpen(request());

        $explain = $options['explain'] ?? false;
        if (!is_array($explain) && $explain) {
            $queryCollector->enableQueryActionWhen('explain', $isStorageOpen);
        }

        if ($options['show_query_result'] ?? false) {
            $queryCollector->enableQueryActionWhen('result', $isStorageOpen);
        }

        $this->addCollector($queryCollector);

        try {
            $events->listen(
                function (QueryExecuted $query) use ($queryCollector, $options): void {
                    // In case Debugbar is disabled after the listener was attached
                    if (!$this->debugbar->shouldCollect('db', true) || !$this->debugbar->isEnabled()) {
                        return;
                    }

                    $threshold = $options['slow_threshold'] ?? false;
                    $onlyThreshold = $options['only_slow_queries'] ?? true;

                    //allow collecting only queries slower than a specified amount of milliseconds
                    if (!$onlyThreshold || !$threshold || $query->time > $threshold) {
                        $queryCollector->addQuery($query);
                    }
                },
            );
        } catch (\Throwable $e) {
            $this->addCollectorException('Cannot listen to Queries', $e);
        }

        try {
            if (method_exists($exceptionHandler, 'reportable')) {
                $exceptionHandler->reportable(function (QueryException $exception) use ($queryCollector): void {
                    $queryCollector->addFailedQuery($exception);
                });

                $exceptionHandler->reportable(function (ViewException $exception) use ($queryCollector): void {
                    $previous = $exception->getPrevious();
                    while ($previous instanceof ViewException) {
                        $previous = $previous->getPrevious();
                    }

                    if ($previous instanceof QueryException) {
                        $queryCollector->addFailedQuery($previous);
                    }
                });
            }
        } catch (\Throwable $e) {
            $this->addCollectorException('Cannot listen to Exceptions in Database ExceptionHandler', $e);
        }

        try {
            $collectTransaction = function (string $event, $connection) use ($queryCollector): void {
                // In case Debugbar is disabled after the listener was attached,
                // e.g. a queue worker polling between jobs
                if (!$this->debugbar->shouldCollect('db', true) || !$this->debugbar->isEnabled()) {
                    return;
                }

                $queryCollector->collectTransactionEvent($event, $connection);
            };

            $events->listen(
                TransactionBeginning::class,
                fn($transaction) => $collectTransaction('Begin Transaction', $transaction->connection),
            );

            $events->listen(
                TransactionCommitted::class,
                fn($transaction) => $collectTransaction('Commit Transaction', $transaction->connection),
            );

            $events->listen(
                TransactionRolledBack::class,
                fn($transaction) => $collectTransaction('Rollback Transaction', $transaction->connection),
            );

            $events->listen(
                'connection.*.beganTransaction',
                fn($event, $params) => $collectTransaction('Begin Transaction', $params[0]),
            );

            $events->listen(
                'connection.*.committed',
                fn($event, $params) => $collectTransaction('Commit Transaction', $params[0]),
            );

            $events->listen(
                'connection.*.rollingBack',
                fn($event, $params) => $collectTransaction('Rollback Transaction', $params[0]),
            );

            $events->listen(
                function (ConnectionEstablished $event) use ($collectTransaction, $queryCollector, $options): void {
                    $collectTransaction('Connection Established', $event->connection);

                    if ($options['memory_usage'] ?? false) {
                        $event->connection->beforeExecuting(function () use ($queryCollector): void {
                            $queryCollector->startMemoryUsage();
                        });
                    }
                },
            );
        } catch (\Throwable $e) {
            $this->addCollectorException('Cannot listen to Queries', $e);
        }
    }
}
