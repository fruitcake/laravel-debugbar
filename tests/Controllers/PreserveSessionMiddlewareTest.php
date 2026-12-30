<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\Controllers;

use Fruitcake\LaravelDebugbar\LaravelDebugbar;
use Fruitcake\LaravelDebugbar\Tests\TestCase;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\File;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionObject;

class PreserveSessionMiddlewareTest extends TestCase
{
    private string $sessionPath;

    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $this->sessionPath = sys_get_temp_dir() . '/debugbar-sessions-' . uniqid();
        File::ensureDirectoryExists($this->sessionPath);

        $app['config']->set('session.driver', 'file');
        $app['config']->set('session.files', $this->sessionPath);
        $app['config']->set('debugbar.route_middleware', ['web']);
        $app['config']->set('debugbar.storage.open', fn(Request $request): bool => $request->session()->get('role') === 'admin');

        $app->resolving(LaravelDebugbar::class, function (LaravelDebugbar $debugbar): void {
            (new ReflectionObject($debugbar))->getProperty('enabled')->setValue($debugbar, true);
        });
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->sessionPath);

        parent::tearDown();
    }

    protected function addWebRoutes(Router $router)
    {
        parent::addWebRoutes($router);

        $router->middleware('web')->group(function (Router $router): void {
            $router->get('session/form', function (Request $request): string {
                $request->session()->put('role', 'admin');
                $request->session()->flash('status', 'Saved');

                return 'form';
            });
            $router->get('session/show', fn(Request $request): array => [
                'role' => $request->session()->get('role'),
                'status' => $request->session()->get('status'),
                'previous' => $request->session()->previousUrl(),
            ]);
        });
    }

    #[DataProvider('debugbarRequests')]
    public function testDebugbarRequestsKeepFlashDataAndPreviousUrl(string $method, string $uri, array $headers, int $status): void
    {
        $this->sendWithSession('GET', 'session/form')->assertOk();

        $this->sendWithSession($method, $uri, $headers)->assertStatus($status);
        $this->sendWithSession($method, $uri, $headers)->assertStatus($status);

        $this->sendWithSession('GET', 'session/show')->assertExactJson([
            'role' => 'admin',
            'status' => 'Saved',
            'previous' => url('session/form'),
        ]);

        // The flash data is still only available for a single request of the application
        $this->sendWithSession('GET', 'session/show')->assertJson(['role' => 'admin', 'status' => null]);
    }

    public static function debugbarRequests(): array
    {
        $ajax = ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'];

        return [
            'asset' => ['GET', '/_debugbar/assets?type=js', [], 200],
            'invalid asset, redirects with errors' => ['GET', '/_debugbar/assets?type=nope', [], 302],
            'open handler' => ['GET', '/_debugbar/open?op=get&id=unknown', $ajax, 200],
            'cache, without a signature' => ['DELETE', '/_debugbar/cache?key=test-key', $ajax, 403],
        ];
    }

    public function testSessionIsKeptWhenItIsRegeneratedInTheStorageOpenCallback(): void
    {
        File::ensureDirectoryExists(config('debugbar.storage.path'));

        // This is what happens when the user is logged in with the remember cookie
        config(['debugbar.storage.open' => fn(Request $request): bool => $request->session()->regenerate(true)]);

        $this->sendWithSession('GET', 'session/form')->assertOk();
        $this->sendWithSession('GET', '/_debugbar/open?op=find')->assertOk()->assertJsonMissing(['method' => 'ERROR']);

        $this->sendWithSession('GET', 'session/show')->assertExactJson([
            'role' => 'admin',
            'status' => 'Saved',
            'previous' => url('session/form'),
        ]);
    }

    /**
     * Send the session cookie of the previous response and read the session from the disk again.
     */
    private function sendWithSession(string $method, string $uri, array $headers = []): TestResponse
    {
        $token = $this->app['session']->token();
        $this->app['session']->forgetDrivers();
        $this->app->forgetInstance('session.store');

        $response = $this->call(
            $method,
            $uri,
            cookies: $this->prepareCookiesForRequest(),
            server: $this->transformHeadersToServerVars($headers + ['X-CSRF-TOKEN' => (string) $token]),
        );

        if ($cookie = $response->getCookie(config('session.cookie'))) {
            $this->withCookie($cookie->getName(), $cookie->getValue());
        }

        return $response;
    }
}
