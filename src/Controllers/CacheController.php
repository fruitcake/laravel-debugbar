<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Controllers;

use Fruitcake\LaravelDebugbar\Requests\CacheDeleteRequest;
use Illuminate\Cache\CacheManager;

class CacheController
{
    /**
     * Forget a cache key
     *
     */
    public function delete(CacheManager $cache, CacheDeleteRequest $request): \Illuminate\Http\JsonResponse
    {
        /** @var \Illuminate\Cache\Repository $store */
        $store = $cache->store($request->validated('store'));

        if ($tags = $request->validated('tags')) {
            $store = $store->tags($tags);
        }

        $success = $store->forget($request->validated('key'));

        return response()->json(compact('success'));
    }
}
