<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests;

use Fruitcake\LaravelDebugbar\LaravelDebugbar;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;

class DebugbarTest extends TestCase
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
            $refObject = new \ReflectionObject($debugbar);
            $refProperty = $refObject->getProperty('enabled');
            $refProperty->setValue($debugbar, true);
        });
    }

    public function testItInjectsOnPlainText(): void
    {
        $crawler = $this->call('GET', 'web/plain');

        static::assertTrue(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testItInjectsOnEmptyResponse(): void
    {
        $crawler = $this->call('GET', 'web/empty');

        static::assertTrue(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testItInjectsOnNullyResponse(): void
    {
        $crawler = $this->call('GET', 'web/null');

        static::assertTrue(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testItDoesntInjectOnCompressedHtml(): void
    {
        $crawler = $this->call('GET', 'web/html-compressed');

        static::assertFalse(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    #[DataProvider('attachmentDispositions')]
    public function testItDoesntInjectOnAttachments(string $disposition): void
    {
        $crawler = $this->call('GET', 'web/download', ['disposition' => $disposition]);

        static::assertSame("id,name\n1,Barry\n", $crawler->content());
        static::assertStringContainsString('html', $crawler->headers->get('Content-Type'));
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public static function attachmentDispositions(): array
    {
        return [
            'with filename' => ['attachment; filename="users.csv"'],
            'without filename' => ['attachment'],
            'uppercase' => ['ATTACHMENT; filename="users.csv"'],
        ];
    }

    public function testItInjectsOnInlineDisposition(): void
    {
        $crawler = $this->call('GET', 'web/download', ['disposition' => 'inline; filename="attachment; users.html"']);

        static::assertTrue(Str::contains($crawler->content(), 'debugbar'));
    }

    public function testItInjectsOnHtml(): void
    {
        $crawler = $this->call('GET', 'web/html');

        static::assertTrue(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testItDoesntInjectOnJson(): void
    {
        $crawler = $this->call('GET', 'api/ping');

        static::assertFalse(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testItDoesntInjectOnJsonLookingString(): void
    {
        $crawler = $this->call('GET', 'web/fakejson');

        static::assertFalse(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testItDoesntInjectsOnHxRequestWithHxTarget(): void
    {
        $crawler = $this->get('web/html', [
            'Hx-Request' => 'true',
            'Hx-Target' => 'main',
        ]);

        static::assertFalse(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testItInjectsOnHxRequestWithoutHxTarget(): void
    {
        $crawler = $this->get('web/html', [
            'Hx-Request' => 'true',
        ]);

        static::assertTrue(Str::contains($crawler->content(), 'debugbar'));
        static::assertEquals(200, $crawler->getStatusCode());
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
    }

    public function testClockworkUsesTheCurrentRequestAfterReset(): void
    {
        $this->app['config']->set('debugbar.clockwork', true);

        foreach (['web/plain', 'web/html'] as $uri) {
            debugbar()->reset();
            debugbar()->enable();

            $crawler = $this->call('GET', $uri);

            static::assertTrue($crawler->headers->has('X-Clockwork-Id'));
            static::assertSame('/' . $uri, debugbar()->getData()['clockwork']['uri']);
        }
    }

    public function testItStoresRequestCorrelationIdFromHeader(): void
    {
        $meta = $this->collectMetaDataForRequest(
            Request::create('web/html', 'GET', server: ['HTTP_PHPDEBUGBAR_REQUEST_ID' => 'abc-123_x.1'])
        );

        static::assertSame('abc-123_x.1', $meta['rid']);
    }

    public function testItSanitizesRequestCorrelationId(): void
    {
        $meta = $this->collectMetaDataForRequest(
            Request::create('web/html', 'GET', server: ['HTTP_PHPDEBUGBAR_REQUEST_ID' => 'a*b/c<>d'])
        );

        static::assertSame('abcd', $meta['rid']);
    }

    public function testItTruncatesRequestCorrelationId(): void
    {
        $meta = $this->collectMetaDataForRequest(
            Request::create('web/html', 'GET', server: ['HTTP_PHPDEBUGBAR_REQUEST_ID' => str_repeat('a', 100)])
        );

        static::assertSame(str_repeat('a', 64), $meta['rid']);
    }

    public function testItOmitsRequestCorrelationIdWhenAbsent(): void
    {
        $meta = $this->collectMetaDataForRequest(Request::create('web/html', 'GET'));

        static::assertArrayNotHasKey('rid', $meta);
    }

    public function testIsStorageOpenReturnsFalseForEmptyClientIp(): void
    {
        $this->app['config']->set('debugbar.storage.open', null);

        $request = Request::create('web/html', 'GET', server: ['REMOTE_ADDR' => '']);

        /** @var LaravelDebugbar $debugbar */
        $debugbar = $this->app->make(LaravelDebugbar::class);

        static::assertSame('', $request->getClientIp());
        static::assertFalse($debugbar->isStorageOpen($request));
    }

    public static function storageOpenIpProvider(): array
    {
        return [
            ['127.0.0.1', true],
            ['127.0.1.1', true],
            ['::1', true],
            ['::ffff:127.0.0.1', true],
            ['172.17.0.1', true],
            ['192.168.1.10', true],
            ['10.0.0.1', true],
            ['fd00::1', true],
            ['169.254.1.1', false],
            ['0.0.0.1', false],
            ['240.0.0.1', false],
            ['::ffff:8.8.8.8', false],
            ['::ffff:192.168.1.10', false],
            ['::ffff:10.0.0.1', false],
            ['::ffff:172.17.0.1', false],
            ['8.8.8.8', false],
            ['2001:db8::1', false],
        ];
    }

    #[DataProvider('storageOpenIpProvider')]
    public function testIsStorageOpenOnlyAllowsLocalAndPrivateIpsByDefault(string $ip, bool $expected): void
    {
        $this->app['config']->set('debugbar.storage.open', null);

        $request = Request::create('web/html', 'GET', server: ['REMOTE_ADDR' => $ip]);

        /** @var LaravelDebugbar $debugbar */
        $debugbar = $this->app->make(LaravelDebugbar::class);

        static::assertSame($expected, $debugbar->isStorageOpen($request));
    }

    private function collectMetaDataForRequest(Request $request): array
    {
        /** @var LaravelDebugbar $debugbar */
        $debugbar = $this->app->make(LaravelDebugbar::class);
        $debugbar->setRequest($request);

        return $debugbar->collectMetaData();
    }

    public function testClockworkUsesTheMaskedKeys(): void
    {
        $this->app['config']->set('debugbar.clockwork', true);
        $this->app['config']->set('debugbar.options.symfony_request.masked', ['iban']);
        $this->app['config']->set('debugbar.options.session.masked', ['bsn']);

        $this->call('GET', 'web/plain?iban=NL00BANK0123456789&bsn=123456782&page=2');

        $data = debugbar()->getData()['clockwork']['getData'];
        static::assertSame('NL***89', $data['iban']);
        static::assertSame('12***', $data['bsn']);
        static::assertSame('2', $data['page']);
    }
}
