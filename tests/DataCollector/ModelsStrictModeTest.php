<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\DataCollector\ModelsCollector;
use Fruitcake\LaravelDebugbar\Support\ModelStrictMode;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Database\Eloquent\Model;

class ModelsStrictModeTest extends TestCase
{
    protected function tearDown(): void
    {
        Model::shouldBeStrict(false);
        ModelStrictMode::resetBaseline();

        parent::tearDown();
    }

    public function testItParsesOnlyKnownBooleanOverrides(): void
    {
        static::assertSame([], ModelStrictMode::overridesFromCookie(null));
        static::assertSame([], ModelStrictMode::overridesFromCookie('not json'));
        static::assertSame([], ModelStrictMode::overridesFromCookie('{"prevent_lazy_loading":"yes"}'));
        static::assertSame(
            ['prevent_lazy_loading' => false],
            ModelStrictMode::overridesFromCookie('{"prevent_lazy_loading":false,"unknown":true}'),
        );
    }

    public function testItOverridesAppStrictModeAndRestoresBaseline(): void
    {
        // As configured by the application, e.g. in AppServiceProvider::boot()
        Model::shouldBeStrict(true);

        ModelStrictMode::apply(['prevent_lazy_loading' => false]);

        static::assertFalse(Model::preventsLazyLoading());
        static::assertTrue(Model::preventsAccessingMissingAttributes());
        static::assertTrue(Model::preventsSilentlyDiscardingAttributes());

        // Clearing the cookie restores the application-configured state,
        // which also prevents overrides leaking between Octane requests.
        ModelStrictMode::apply([]);

        static::assertTrue(Model::preventsLazyLoading());
    }

    public function testCollectorOnlyExposesToggleWhenEnabled(): void
    {
        $collector = new ModelsCollector();
        $collector->setXdebugLinkTemplate('');

        static::assertArrayNotHasKey('strict_mode', $collector->collect());
        static::assertSame('PhpDebugBar.Widgets.TableVariableListWidget', $collector->getWidgets()['models']['widget']);
        static::assertSame([], $collector->getAssets());

        Model::preventLazyLoading(true);
        $collector = new ModelsCollector(true, ['prevent_lazy_loading' => true]);
        $collector->setXdebugLinkTemplate('');
        $data = $collector->collect();

        static::assertSame(ModelStrictMode::COOKIE, $data['strict_mode']['cookie']);
        static::assertTrue($data['strict_mode']['settings']['prevent_lazy_loading']['enabled']);
        static::assertTrue($data['strict_mode']['settings']['prevent_lazy_loading']['overridden']);
        static::assertFalse($data['strict_mode']['settings']['prevent_accessing_missing_attributes']['overridden']);
        static::assertSame('PhpDebugBar.Widgets.LaravelModelsWidget', $collector->getWidgets()['models']['widget']);
        static::assertArrayHasKey('js', $collector->getAssets());
    }
}
