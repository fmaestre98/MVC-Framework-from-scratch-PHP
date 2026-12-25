<?php

declare(strict_types=1);

namespace Lib;

class RouteRegistrar
{
    public function __construct(
        private string $method,
        private string $uri,
    ) {
    }

    /** @param list<string>|string $middleware */
    public function middleware(array|string $middleware): self
    {
        Route::addMiddleware($this->method, $this->uri, (array) $middleware);
        return $this;
    }
}
