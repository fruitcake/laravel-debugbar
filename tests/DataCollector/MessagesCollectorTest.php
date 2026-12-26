<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Symfony\Component\VarDumper\VarDumper;

class MessagesCollectorTest extends TestCase
{
    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('debugbar.options.messages.capture_dumps', true);
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Keep dump() out of Laravel's CLI dumper and isolated from earlier tests.
        VarDumper::setHandler(null);
    }

    protected function tearDown(): void
    {
        VarDumper::setHandler(null);

        parent::tearDown();
    }

    public function testUnlabeledDumpHasNoContext(): void
    {
        debugbar()->boot();

        dump('hello');

        $message = $this->messageWithText('hello');

        static::assertNull($message['context']);
        static::assertNull($message['context_json']);
    }

    public function testUnlabeledDumpKeepsPlaceholderText(): void
    {
        debugbar()->boot();

        dump('Hello {0} world');

        $messages = debugbar()->getCollector('messages')->collect()['messages'];

        static::assertContains('Hello {0} world', array_column($messages, 'message'));
    }

    public function testLabeledDumpKeepsLabelAsContext(): void
    {
        debugbar()->boot();

        VarDumper::dump('hello', 'My label');

        static::assertSame(['My label'], $this->messageWithText('hello')['context_json']);
    }

    public function testMultiValueDumpKeepsLabelsAsContext(): void
    {
        debugbar()->boot();

        dump('first', 'second');

        static::assertSame(['1'], $this->messageWithText('first')['context_json']);
        static::assertSame(['2'], $this->messageWithText('second')['context_json']);
    }

    private function messageWithText(string $text): array
    {
        $messages = debugbar()->getCollector('messages')->collect()['messages'];

        foreach ($messages as $message) {
            if ($message['message'] === $text) {
                return $message;
            }
        }

        static::fail("No collected message has text '$text'");
    }
}
