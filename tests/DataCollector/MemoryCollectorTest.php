<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\Tests\TestCase;

class MemoryCollectorTest extends TestCase
{
    public function testItResetsPeakUsageWhenConfigured(): void
    {
        config()->set('debugbar.options.memory.reset_peak', true);

        $data = str_repeat('x', 20 * 1024 * 1024);
        unset($data);
        $peakBeforeBoot = memory_get_peak_usage();

        debugbar()->boot();

        static::assertLessThan($peakBeforeBoot, debugbar()->getCollector('memory')->collect()['peak_usage']);
    }
}
