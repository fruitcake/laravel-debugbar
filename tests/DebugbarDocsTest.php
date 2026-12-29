<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests;

use Fruitcake\LaravelDebugbar\LaravelDebugbar;
use Fruitcake\LaravelDebugbar\Tests\Models\User;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DebugbarDocsTest extends TestCase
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

    public function testItInjectsOnDocs(): void
    {
        /** @var Router $router */
        $router = $this->app['router'];
        $this->app['config']->set('debugbar.hide_empty_tabs', true);

        $this->loadLaravelMigrations();

        Http::fake([
            'packagist.org/*' => Http::response([
                'downloads' => [
                    'total' => 117241469,
                    'monthly' => 2006302,
                    'daily' => 109736,
                ],
            ], 200, []),
        ]);

        $router->get('docs', function () {
            debugbar()->addMessage('Hello Artisans!');
            debugbar()->warning('Watch out for ..');
            debugbar()->error('Bugs!');

            User::create(['email' => 'demo@example.com', 'name' => 'Barry', 'password' => bcrypt('secret')]);
            User::count();
            User::where('name', 'Barry')->first();
            User::where('id', 1)->get();
            User::where('id', 1)->get();
            User::where('id', 1)->get();

            view('dashboard')->render();

            Http::get('https://packagist.org/packages/barryvdh/laravel-debugbar/stats.json')->json();

            debugbar()->addException(new \RuntimeException('Whoops! This is just a demo'));

            return '';
        });

        $crawler = $this->call('GET', 'docs');

        static::assertTrue(Str::contains($crawler->content(), 'debugbar'));
        static::assertNotEmpty($crawler->headers->get('phpdebugbar-id'));
        static::assertEquals(200, $crawler->getStatusCode());

        @mkdir(__DIR__ . '/../build/docs/assets', 0o777, true);

        // Store output for test
        file_put_contents(__DIR__ . '/../build/docs/render.html', $crawler->getContent());

        $css = $this->call('GET', '/_debugbar/assets?type=css');
        static::assertEquals(200, $css->getStatusCode());
        static::assertNotEmpty($css->getContent());
        file_put_contents(__DIR__ . '/../build/docs/assets/debugbar.css', $css->getContent());

        $js = $this->call('GET', '/_debugbar/assets?type=js');
        static::assertEquals(200, $js->getStatusCode());
        static::assertNotEmpty($js->getContent());
        file_put_contents(__DIR__ . '/../build/docs/assets/debugbar.js', $this->call('GET', '/_debugbar/assets?type=js')->getContent());

    }
}
