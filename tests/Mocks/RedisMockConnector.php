<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\Mocks;

use Closure;
use Illuminate\Contracts\Redis\Connector;
use Illuminate\Redis\Connections\Connection;
use RuntimeException;

/**
 * Creates real Laravel connections, but without a Redis server. The lpush command always fails.
 */
class RedisMockConnector implements Connector
{
    public function connect(array $config, array $options): Connection
    {
        return new class extends Connection {
            public function __construct()
            {
                $this->client = new class {
                    public function __call(string $method, array $parameters): bool
                    {
                        return $method === 'lpush' ? throw new RuntimeException('WRONGTYPE employee:42') : true;
                    }
                };
            }

            public function createSubscription($channels, Closure $callback, $method = 'subscribe'): void {}
        };
    }

    public function connectToCluster(array $config, array $clusterOptions, array $options): Connection
    {
        return $this->connect($config, $options);
    }
}
