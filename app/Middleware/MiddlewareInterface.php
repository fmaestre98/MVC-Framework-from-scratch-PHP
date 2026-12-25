<?php

declare(strict_types=1);

namespace App\Middleware;

use Lib\Request;

interface MiddlewareInterface
{
    public function handle(Request $request, callable $next): mixed;
}
