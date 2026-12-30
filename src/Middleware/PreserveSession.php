<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Session\Store;

readonly class PreserveSession
{
    /**
     * Handle an incoming request.
     *
     * The Debugbar requests can use the session when `web` is added to the route middleware, but
     * they should not remove the flash data or become the previous URL of the application.
     *
     * @param Request $request
     */
    public function handle($request, Closure $next): mixed
    {
        $response = $next($request);

        $session = $request->hasSession() ? $request->session() : null;
        if ($session instanceof Store) {
            $session->reflash();
            $session->save();

            // StartSession does not store the previous URL (or save again) for precognitive requests
            $request->attributes->set('precognitive', true);
        }

        return $response;
    }
}
