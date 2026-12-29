<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\Mocks;

class MockInvokableController
{
    public function __invoke()
    {
        return view('dashboard');
    }
}
