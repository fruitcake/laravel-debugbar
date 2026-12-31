<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;

class ViewCollectorTest extends TestCase
{
    use RefreshDatabase;

    public function testIdeLinksAreAbsolutePaths(): void
    {

        debugbar()->boot();

        /** @var \Fruitcake\LaravelDebugbar\DataCollector\ViewCollector $collector */
        $collector = debugbar()->getCollector('views');
        $collector->addView(
            view('dashboard'),
        );

        tap(Arr::first($collector->collect()['templates']), function (array $template): void {
            $this->assertEquals(
                'phpstorm://open?file=' . rawurlencode(str_replace('\\', '/', realpath(__DIR__ . '/../resources/views/dashboard.blade.php'))) . '&line=1',
                $template['xdebug_link']['url'],
            );
        });
    }

    public function testItCollectsBladeRenderCalledByAnInternalFunction(): void
    {
        debugbar()->boot();

        static::assertSame(['one', 'two'], array_map(Blade::render(...), ['one', 'two']));
        static::assertSame(['three'], array_map([Blade::getFacadeRoot(), 'render'], ['three']));

        $templates = debugbar()->getCollector('views')->collect()['templates'];

        static::assertSame(['render', 'render', 'render'], array_column($templates, 'type'));
    }
}
