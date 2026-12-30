<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\DataCollector;

use DebugBar\DataCollector\HasTimeDataCollector;
use DebugBar\DataCollector\Resettable;
use DebugBar\DataCollector\TimeDataCollector;
use Illuminate\Redis\Events\CommandExecuted;
use Illuminate\Redis\Events\CommandFailed;
use Illuminate\Support\Str;

class RedisCollector extends TimeDataCollector implements Resettable
{
    use HasTimeDataCollector;

    /** Longer commands and arguments are cut off */
    protected int $maxCommandLength = 1024;

    /** The arguments of these commands can contain the password of the server */
    protected array $hiddenCommands = ['ACL', 'AUTH', 'CONFIG', 'HELLO', 'MIGRATE'];

    protected int $commandCount = 0;

    /**
     * @param int $limit Commands after the limit are only counted, use 0 for no limit
     */
    public function __construct(float $requestStartTime, protected bool $collectValues = true, protected int $limit = 500)
    {
        parent::__construct($requestStartTime);
    }

    public function addCommand(CommandExecuted|CommandFailed $event): void
    {
        $this->commandCount++;

        if ($this->limit > 0 && $this->commandCount > $this->limit) {
            return;
        }

        $failed = $event instanceof CommandFailed;
        $end = microtime(true);
        $start = $failed ? $end : $end - ($event->time ?? 0) / 1000;

        $command = $this->formatCommand($event->command, $event->parameters);
        $label = ($failed ? "failed\t" : '') . Str::limit($command, 100);
        $params = ['connection' => $event->connectionName, 'command' => $command];

        if ($this->collectValues && $this->isScript($event->command)) {
            // The command only shows the keys and arguments, a script would hide them
            $params['script'] = $this->formatArgument($event->parameters[0] ?? null);
        }

        if ($failed) {
            // The message can contain the arguments
            $showMessage = $this->collectValues && !$this->isHidden($event->command);
            $params['error'] = $showMessage ? $event->exception->getMessage() : $event->exception::class;
        }

        $this->addMeasure($label, $start, $end, $params, $event->connectionName);

        if ($this->hasTimeDataCollector()) {
            $this->addTimeMeasure("Redis $label", $start, $end);
        }
    }

    protected function formatCommand(string $command, array $parameters): string
    {
        $command = strtoupper($command);

        if ($this->isHidden($command)) {
            return "$command ***";
        }

        $keyCount = 1;
        if ($this->isScript($command)) {
            // The arguments are an array before the number of keys with PhpRedis, and come after it with Predis
            [$keyCount, $parameters] = is_array($parameters[1] ?? null)
                ? [$parameters[2] ?? 0, $parameters[1]]
                : [$parameters[1] ?? 0, array_slice($parameters, 2)];
        }

        $isMap = in_array($command, ['HMSET', 'HSET', 'MSET', 'MSETNX'], true)
            // With Predis this is [member => score], with PhpRedis it has options like NX
            || ($command === 'ZADD' && is_array($parameters[1] ?? null) && is_numeric(reset($parameters[1])));

        $arguments = [];
        foreach ($parameters as $parameter) {
            array_push($arguments, ...$this->flattenParameter($parameter, $isMap));
        }

        if (!$this->collectValues) {
            $arguments = array_slice($arguments, 0, min(1, (int) $keyCount));
        }

        foreach ($arguments as $argument) {
            if (strlen($command) > $this->maxCommandLength) {
                return "$command ...";
            }

            $command .= ' ' . $this->formatArgument($argument);
        }

        return $command;
    }

    protected function isHidden(string $command): bool
    {
        return in_array(strtoupper($command), $this->hiddenCommands, true);
    }

    protected function isScript(string $command): bool
    {
        return str_starts_with(strtoupper($command), 'EVAL');
    }

    /**
     * Redis gets arrays as a flat list: ['name' => 'anna'] becomes name anna
     *
     * @param bool $isMap Whether numeric keys are sent too, like the employee ids in [42 => 12, 43 => 5]
     */
    protected function flattenParameter(mixed $parameter, bool $isMap): array
    {
        if (!is_array($parameter)) {
            // Redis gets an empty string for a field without a value, null is an option that is not used
            return $parameter === null && !$isMap ? [] : [$parameter];
        }

        $arguments = [];
        foreach ($parameter as $key => $value) {
            if ($isMap || is_string($key)) {
                $arguments[] = $key;
            }

            array_push($arguments, ...$this->flattenParameter($value, $isMap));
        }

        return $arguments;
    }

    protected function formatArgument(mixed $argument): string
    {
        if ($argument !== null && !is_scalar($argument) && !$argument instanceof \Stringable) {
            return get_debug_type($argument);
        }

        $argument = (string) $argument;
        if ($argument === '') {
            return '""';
        }

        $start = mb_strcut($argument, 0, $this->maxCommandLength);

        if (!mb_check_encoding($start, 'UTF-8')) {
            return '[BINARY ' . $this->getDataFormatter()->formatBytes(strlen($argument)) . ']';
        }

        return $start === $argument ? $argument : "$start...";
    }

    public function collect(): array
    {
        $data = parent::collect();

        $hidden = $this->commandCount - count($data['measures']);
        if ($hidden > 0) {
            $data['measures'][] = [
                'label' => "... $hidden more commands are not shown, the limit can be raised in the config (debugbar.options.redis.limit)",
                'start' => $data['end'],
                'relative_start' => $data['duration'],
                'duration' => 0,
            ];
        }

        $data['nb_measures'] = $data['count'] = $this->commandCount;

        return $data;
    }

    public function reset(): void
    {
        parent::reset();
        $this->commandCount = 0;
    }

    public function getName(): string
    {
        return 'redis';
    }

    public function getWidgets(): array
    {
        return [
            'redis' => [
                'icon' => 'bolt',
                'widget' => 'PhpDebugBar.Widgets.TimelineWidget',
                'map' => 'redis',
                'default' => '{}',
            ],
            'redis:badge' => [
                'map' => 'redis.nb_measures',
                'default' => 'null',
            ],
        ];
    }
}
