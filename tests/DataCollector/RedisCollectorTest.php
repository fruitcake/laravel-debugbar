<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\DataCollector\RedisCollector;
use Fruitcake\LaravelDebugbar\Support\Octane\ResetDebugbar;
use Fruitcake\LaravelDebugbar\Tests\Mocks\RedisMockConnector;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Http\Request;
use Illuminate\Redis\Events\CommandExecuted;
use Illuminate\Redis\Events\CommandFailed;
use Illuminate\Redis\RedisManager;
use Illuminate\Support\Facades\Redis;
use Laravel\Octane\CurrentApplication;
use Laravel\Octane\Events\RequestReceived;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;

class RedisCollectorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.redis.client' => 'mock']);
        $this->app->resolving('redis', function (RedisManager $redis): void {
            $redis->extend('mock', fn() => new RedisMockConnector());
        });
    }

    public function testItCollectsCommandsOfAllConnections(): void
    {
        // This connection exists before the Debugbar is booted, the other one is created later
        $connection = Redis::connection('default');
        $this->enableCollector();

        $connection->command('zadd', ['leave:queue', ['anna' => 5, 'ben' => 3]]);
        Redis::connection('cache')->get('employee:42');

        $data = $this->collect();

        static::assertSame(['ZADD leave:queue anna 5 ben 3', 'GET employee:42'], array_column($data['measures'], 'label'));
        static::assertSame(['default', 'cache'], array_column($data['measures'], 'collector'));
        static::assertSame(2, $data['nb_measures']);
    }

    public function testItUsesTheTimeOfTheEvent(): void
    {
        $collector = new RedisCollector(microtime(true));

        $collector->addCommand(new CommandExecuted('get', ['employee:42'], 12.5, Redis::connection()));

        static::assertEqualsWithDelta(0.0125, $collector->collect()['measures'][0]['duration'], 0.0001);
    }

    #[TestWith([null])]
    #[TestWith([['events' => false]], 'published config without the redis key')]
    public function testItIsDisabledByDefault(?array $collectors): void
    {
        if ($collectors !== null) {
            config(['debugbar.collectors' => $collectors]);
        }
        debugbar()->enable();

        static::assertFalse(debugbar()->hasCollector('redis'));
        static::assertFalse($this->app->resolved('redis'));
        static::assertFalse($this->app['events']->hasListeners(CommandExecuted::class));
        static::assertNull(Redis::connection()->getEventDispatcher());
    }

    public function testItDoesNotResolveRedis(): void
    {
        $this->enableCollector();
        $this->get('web/html')->assertOk();

        static::assertTrue(debugbar()->hasCollector('redis'));
        static::assertFalse($this->app->resolved('redis'));
    }

    public function testItDoesNotConnectToRedis(): void
    {
        $this->app->make('redis');
        $this->enableCollector();
        $this->get('web/html')->assertOk();

        static::assertEmpty(Redis::connections());
    }

    public function testItDoesNotCollectWhenTheDebugbarIsDisabled(): void
    {
        $this->enableCollector();
        debugbar()->disable();

        Redis::get('employee:42');

        static::assertSame(0, $this->collect()['nb_measures']);
    }

    #[DataProvider('failedCommandProvider')]
    public function testItMarksFailedCommands(bool $values, string $label, string $error): void
    {
        if (!class_exists(CommandFailed::class)) {
            static::markTestSkipped('CommandFailed is not available in this Laravel version');
        }

        $this->enableCollector(['values' => $values]);

        try {
            Redis::lpush('employee:42', 'anna');
            static::fail('The exception should not be caught');
        } catch (RuntimeException) {
        }

        $measure = $this->collect()['measures'][0];
        static::assertSame($label, $measure['label']);
        static::assertSame($error, $measure['params']['error']);
    }

    public static function failedCommandProvider(): array
    {
        return [
            'with values' => [true, "failed\tLPUSH employee:42 anna", 'WRONGTYPE employee:42'],
            'without values' => [false, "failed\tLPUSH employee:42", RuntimeException::class],
        ];
    }

    public function testItOnlyShowsTheKeyWithoutValues(): void
    {
        $this->enableCollector(['values' => false]);

        Redis::set('employee:42', 'private data');
        Redis::mset(['employee:42' => 'private data']);
        Redis::eval("return 'private data'", 1, 'employee:42', 'private data');
        Redis::eval('return ARGV[1]', 0, 'private data');

        $data = $this->collect();
        static::assertSame(
            ['SET employee:42', 'MSET employee:42', 'EVAL employee:42', 'EVAL'],
            array_column($data['measures'], 'label'),
        );
        static::assertStringNotContainsString('private data', json_encode($data));
    }

    #[DataProvider('commandProvider')]
    public function testItFormatsTheArguments(string $command, array $parameters, string $label): void
    {
        $collector = new RedisCollector(microtime(true));

        $collector->addCommand(new CommandExecuted($command, $parameters, 1.0, Redis::connection()));

        static::assertSame($label, $collector->collect()['measures'][0]['label']);
    }

    public static function commandProvider(): array
    {
        return [
            'options' => ['set', ['employee:42', 'anna', ['NX', 'EX' => 60]], 'SET employee:42 anna NX EX 60'],
            'empty options' => ['set', ['employee:42', 'anna', null], 'SET employee:42 anna'],
            'other types' => ['set', ['employee:42', false, 1.5, fn() => null], 'SET employee:42 "" 1.5 Closure'],
            'no arguments' => ['ping', [], 'PING'],
            'binary' => ['set', ['photo:42', "\xff\xd8\xff"], 'SET photo:42 [BINARY 3B]'],
            'long' => ['set', ['note:42', str_repeat('é', 5000)], 'SET note:42 ' . str_repeat('é', 88) . '...'],
            'list' => ['mget', [['employee:42', 'employee:43']], 'MGET employee:42 employee:43'],
            'list with gaps' => ['mget', [[1 => 'employee:42', 3 => 'employee:43']], 'MGET employee:42 employee:43'],
            'numbers as keys' => ['hmset', ['leave:days', [42 => 12, 43 => 5]], 'HMSET leave:days 42 12 43 5'],
            'numbers from 0 as keys' => ['mset', [[12, 5]], 'MSET 0 12 1 5'],
            'field without a value' => ['hmset', ['employee:42', ['phone' => null, 'name' => 'anna']], 'HMSET employee:42 phone "" name anna'],
            'scores with Predis' => ['zadd', ['leave:days', [42 => 12, 43 => 5]], 'ZADD leave:days 42 12 43 5'],
            'scores with PhpRedis' => ['zadd', ['leave:days', ['NX'], 12, 42], 'ZADD leave:days NX 12 42'],
            'nested options' => ['sort', ['leave:queue', ['limit' => [0, 10], 'alpha' => true]], 'SORT leave:queue limit 0 10 alpha 1'],
            'script with PhpRedis' => ['eval', ['return 1', ['leave:queue', 'anna'], 1], 'EVAL leave:queue anna'],
            'script with Predis' => ['eval', ['return 1', 1, 'leave:queue', 'anna'], 'EVAL leave:queue anna'],
            'stringable' => ['get', [str('employee:42')], 'GET employee:42'],
            'server password' => ['auth', ['hr', 'my-password'], 'AUTH ***'],
            'server password in the config' => ['config', ['SET', 'requirepass', 'my-password'], 'CONFIG ***'],
        ];
    }

    public function testItCutsOffLongCommands(): void
    {
        $this->enableCollector();

        Redis::set('note:42', str_repeat('a', 5000));
        Redis::del(array_fill(0, 5000, 'note:42'));

        [$set, $del] = array_column(array_column($this->collect()['measures'], 'params'), 'command');
        static::assertSame('SET note:42 ' . str_repeat('a', 1024) . '...', $set);
        static::assertStringEndsWith('note:42 ...', $del);
        static::assertLessThan(1100, strlen($del));
    }

    public function testItDoesNotShowTheServerPasswordInErrors(): void
    {
        if (!class_exists(CommandFailed::class)) {
            static::markTestSkipped('CommandFailed is not available in this Laravel version');
        }

        $collector = new RedisCollector(microtime(true));
        $exception = new RuntimeException("unknown command 'CONFIG', with args beginning with: 'SET' 'requirepass' 'my-password'");

        $collector->addCommand(new CommandFailed('config', ['SET', 'requirepass', 'my-password'], $exception, Redis::connection()));

        static::assertStringNotContainsString('my-password', json_encode($collector->collect()));
    }

    public function testItShowsScriptsInTheDetails(): void
    {
        $this->enableCollector();

        Redis::eval('return 1', 1, 'leave:queue', 'anna');
        Redis::get('employee:42');

        $params = array_column($this->collect()['measures'], 'params');
        static::assertSame('return 1', $params[0]['script']);
        static::assertArrayNotHasKey('script', $params[1]);
    }

    public function testItLimitsTheCommands(): void
    {
        $this->enableCollector(['limit' => 2]);

        foreach (range(1, 5) as $id) {
            Redis::get("employee:$id");
        }

        $this->collect();
        $data = $this->collect();
        static::assertCount(3, $data['measures']);
        static::assertSame('GET employee:2', $data['measures'][1]['label']);
        static::assertStringStartsWith('... 3 more commands are not shown', $data['measures'][2]['label']);
        static::assertSame(5, $data['nb_measures']);
    }

    #[TestWith([0])]
    #[TestWith([null])]
    public function testTheLimitCanBeDisabled(?int $limit): void
    {
        $this->enableCollector(['limit' => $limit]);

        for ($i = 0; $i < 501; $i++) {
            Redis::get('employee:42');
        }

        static::assertCount(501, $this->collect()['measures']);
    }

    public function testItCanAddCommandsToTheTimeline(): void
    {
        $this->enableCollector(['timeline' => true]);

        Redis::get('employee:42');

        static::assertContains('Redis GET employee:42', array_column(debugbar()->getTimeCollector()->getMeasures(), 'label'));
    }

    public function testItCollectsEachOctaneRequest(): void
    {
        if (!class_exists(RequestReceived::class)) {
            static::markTestSkipped('Octane is not installed');
        }

        config(['debugbar.enabled' => true]);
        (new \ReflectionProperty($this->app, 'isRunningInConsole'))->setValue($this->app, false);
        $this->enableCollector(['limit' => 1]);

        foreach (['employee:42', 'employee:43'] as $key) {
            // Octane handles each request with a clone, so Redis is resolved again
            $sandbox = clone $this->app;
            CurrentApplication::set($sandbox);
            (new ResetDebugbar())->handle(new RequestReceived($this->app, $sandbox, Request::create('/')));

            Redis::get($key);

            static::assertSame(["GET $key"], array_column($this->collect()['measures'], 'label'));
        }

        CurrentApplication::set($this->app);
    }

    private function enableCollector(array $options = []): void
    {
        config(['debugbar.collectors.redis' => true]);
        foreach ($options as $name => $value) {
            config(["debugbar.options.redis.$name" => $value]);
        }
        debugbar()->enable();
    }

    private function collect(): array
    {
        return debugbar()->getCollector('redis')->collect();
    }
}
