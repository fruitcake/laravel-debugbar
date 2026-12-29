<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests;

use Fruitcake\LaravelDebugbar\LaravelDebugbar;
use ReflectionObject;

class ErrorHandlerTest extends TestCase
{
    /**
     * Define environment setup.
     *
     * @param \Illuminate\Foundation\Application $app
     *
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        // Force the Debugbar to Enable on test/cli applications
        $app->resolving(LaravelDebugbar::class, function ($debugbar): void {
            $refObject = new ReflectionObject($debugbar);
            $refProperty = $refObject->getProperty('enabled');
            $refProperty->setValue($debugbar, true);
        });

        // Enable collectors needed for error handling
        $app['config']->set('debugbar.collectors.messages', true);
        $app['config']->set('debugbar.collectors.exceptions', true);

        $app['config']->set('debugbar.error_handler', true);
        // Exclude deprecation warnings
        $app['config']->set('debugbar.error_level', E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }

    public function testErrorHandlerRespectsCustomErrorLevel(): void
    {
        $app = $this->app;

        $debugbar = $app->make(LaravelDebugbar::class);
        $debugbar->boot();

        // Get initial message count
        $initialCount = 0;
        if ($debugbar->hasCollector('messages')) {
            $initialCount = count($debugbar->getCollector('messages')->collect()['messages']);
        }

        // Trigger a deprecation warning - should NOT be captured
        @trigger_error('Test deprecation warning', E_USER_DEPRECATED);

        // Check that error was NOT captured
        if ($debugbar->hasCollector('messages')) {
            $messages = $debugbar->getCollector('messages')->collect();
            $newCount = count($messages['messages']);
            static::assertEquals($initialCount, $newCount, 'Deprecation warning should not be captured when excluded from error_level');
        }

        // Trigger a warning (not a deprecation) - should be captured
        @trigger_error('Test warning', E_USER_WARNING);

        // Check that warning WAS captured
        if ($debugbar->hasCollector('messages')) {
            $messages = $debugbar->getCollector('messages')->collect();
            $finalCount = count($messages['messages']);
            static::assertGreaterThan($initialCount, $finalCount, 'Non-deprecation errors should still be captured');
        }
    }

    public function testPreviousErrorHandlerReceivesTheOriginalFile(): void
    {
        $received = null;
        set_error_handler(function (int $level, string $message, string $file, int $line) use (&$received): bool {
            $received = [$message, $file, $line];

            return true;
        });

        try {
            // The shared instance is already booted, with the handler of Laravel as previous handler
            $debugbar = new LaravelDebugbar($this->app, $this->app['request']);
            $this->app->instance(LaravelDebugbar::class, $debugbar);
            $debugbar->boot();

            trigger_error('Test warning', E_USER_WARNING);
            $line = __LINE__ - 1;
        } finally {
            restore_error_handler();
            restore_error_handler();
        }

        static::assertSame(['Test warning', __FILE__, $line], $received);
        static::assertStringContainsString(
            'Test warning on ',
            json_encode($debugbar->getMessagesCollector()->collect())
        );
    }

    public function testBootWithAnExistingTimeCollector(): void
    {
        $debugbar = new LaravelDebugbar($this->app, $this->app['request']);
        $this->app->instance(LaravelDebugbar::class, $debugbar);
        $debugbar->addCollector($debugbar->getTimeCollector());

        try {
            $debugbar->boot();
        } finally {
            restore_error_handler();
        }

        static::assertSame($debugbar->getTimeCollector(), $debugbar->getCollector('time'));
    }
}
