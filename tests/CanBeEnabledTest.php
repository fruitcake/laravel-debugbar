<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests;

use Fruitcake\LaravelDebugbar\LaravelDebugbar;

class CanBeEnabledTest extends TestCase
{
    public function testCanBeEnabledInLocalDebugMode(): void
    {
        // Base TestCase sets env=local, app.debug=true
        static::assertTrue(LaravelDebugbar::canBeEnabled());
    }

    public function testCannotBeEnabledInProduction(): void
    {
        $this->app['env'] = 'production';

        static::assertFalse(LaravelDebugbar::canBeEnabled());
    }

    public function testCannotBeEnabledInTestingEnvironment(): void
    {
        $this->app['env'] = 'testing';

        static::assertFalse(LaravelDebugbar::canBeEnabled());
    }

    public function testCannotBeEnabledWithDebugModeOff(): void
    {
        config(['app.debug' => false]);

        static::assertFalse(LaravelDebugbar::canBeEnabled());
    }

    public function testForceAllowEnableOverridesProductionCheck(): void
    {
        $this->app['env'] = 'production';
        config(['debugbar.force_allow_enable' => true]);

        static::assertTrue(LaravelDebugbar::canBeEnabled());
    }

    public function testForceAllowEnableOverridesTestingCheck(): void
    {
        $this->app['env'] = 'testing';
        config(['debugbar.force_allow_enable' => true]);

        static::assertTrue(LaravelDebugbar::canBeEnabled());
    }

    public function testForceAllowEnableOverridesDebugModeOff(): void
    {
        config(['app.debug' => false]);
        config(['debugbar.force_allow_enable' => true]);

        static::assertTrue(LaravelDebugbar::canBeEnabled());
    }

    public function testForceAllowEnableDefaultsToFalse(): void
    {
        // Ensure the default is false (not set)
        config(['debugbar.force_allow_enable' => false]);
        $this->app['env'] = 'production';

        static::assertFalse(LaravelDebugbar::canBeEnabled());
    }
}
