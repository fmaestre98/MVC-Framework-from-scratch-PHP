<?php

declare(strict_types=1);

namespace Lib;

use App\Middleware\MiddlewareInterface;
use Throwable;

class Route
{
    /** @var array<string, array<string, array{callback: mixed, middleware: list<string>}>> */
    private static array $routes = [];

    /** @var array<string, class-string<MiddlewareInterface>> */
    private static array $aliases = [];

    /** @var list<string> */
    private static array $globalMiddleware = [];

    public static function reset(): void
    {
        self::$routes = [];
        self::$aliases = [];
        self::$globalMiddleware = [];
    }

    /** @param class-string<MiddlewareInterface> $class */
    public static function aliasMiddleware(string $name, string $class): void
    {
        self::$aliases[$name] = $class;
    }

    /** @param list<string> $middleware */
    public static function globalMiddleware(array $middleware): void
    {
        self::$globalMiddleware = $middleware;
    }

    public static function get(string $uri, mixed $callback): RouteRegistrar
    {
        return self::add('GET', $uri, $callback);
    }

    public static function post(string $uri, mixed $callback): RouteRegistrar
    {
        return self::add('POST', $uri, $callback);
    }

    public static function put(string $uri, mixed $callback): RouteRegistrar
    {
        return self::add('PUT', $uri, $callback);
    }

    public static function patch(string $uri, mixed $callback): RouteRegistrar
    {
        return self::add('PATCH', $uri, $callback);
    }

    public static function delete(string $uri, mixed $callback): RouteRegistrar
    {
        return self::add('DELETE', $uri, $callback);
    }

    /** @param list<string> $middleware */
    public static function addMiddleware(string $method, string $uri, array $middleware): void
    {
        $uri = self::normalize($uri);
        if (!isset(self::$routes[$method][$uri])) {
            return;
        }

        self::$routes[$method][$uri]['middleware'] = array_values(array_unique(array_merge(
            self::$routes[$method][$uri]['middleware'],
            $middleware,
        )));
    }

    public static function dispatch(?Request $request = null): Response
    {
        $request ??= Request::capture();
        $method = $request->method();
        if ($method === 'HEAD') {
            $method = 'GET';
        }
        $path = self::normalize($request->path());

        foreach (self::$routes[$method] ?? [] as $uri => $route) {
            $params = self::match($uri, $path);
            if ($params === null) {
                continue;
            }

            try {
                $result = self::runPipeline($request, $route, $params);
                return Response::make($result);
            } catch (Throwable $exception) {
                Logger::error($exception->getMessage(), [
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ]);

                $debug = (bool) Config::get('app', 'debug', false);
                $content = View::render('errors.500', [
                    'title' => 'Server error',
                    'message' => $debug ? $exception->getMessage() : 'Something went wrong.',
                ]);

                return Response::html($content, 500);
            }
        }

        return self::notFound();
    }

    public static function notFound(): Response
    {
        $content = View::render('errors.404', [
            'title' => 'Not found',
        ]);

        return Response::html($content, 404);
    }

    private static function add(string $method, string $uri, mixed $callback): RouteRegistrar
    {
        $uri = self::normalize($uri);
        self::$routes[$method][$uri] = [
            'callback' => $callback,
            'middleware' => [],
        ];

        return new RouteRegistrar($method, $uri);
    }

    private static function normalize(string $uri): string
    {
        $uri = '/' . trim($uri, '/');
        return $uri === '/' ? '/' : rtrim($uri, '/');
    }

    /** @return list<string>|null */
    private static function match(string $route, string $path): ?array
    {
        $pattern = preg_replace(
            '/\\\\:([A-Za-z_][A-Za-z0-9_]*)/',
            '([A-Za-z0-9_-]+)',
            preg_quote($route, '#'),
        );

        if (!is_string($pattern) || preg_match('#^' . $pattern . '$#', $path, $matches) !== 1) {
            return null;
        }

        array_shift($matches);
        return array_values($matches);
    }

    /**
     * @param array{callback: mixed, middleware: list<string>} $route
     * @param list<string> $params
     */
    private static function runPipeline(Request $request, array $route, array $params): mixed
    {
        $middleware = array_merge(self::$globalMiddleware, $route['middleware']);
        $pipeline = array_reduce(
            array_reverse($middleware),
            static function (callable $next, string $name) use ($request): callable {
                return static function () use ($next, $name, $request) {
                    $class = self::$aliases[$name] ?? $name;
                    $instance = new $class();
                    if (!$instance instanceof MiddlewareInterface) {
                        throw new \RuntimeException('Invalid middleware: ' . $name);
                    }

                    return $instance->handle($request, $next);
                };
            },
            static function () use ($route, $params, $request) {
                return self::invoke($route['callback'], $params, $request);
            },
        );

        return $pipeline();
    }

    /** @param list<string> $params */
    private static function invoke(mixed $callback, array $params, Request $request): mixed
    {
        if (is_array($callback)) {
            $controller = new $callback[0]();
            $method = $callback[1];
            $args = $params;

            $reflection = new \ReflectionMethod($controller, $method);
            $first = $reflection->getParameters()[0] ?? null;
            $type = $first?->getType();
            if ($type instanceof \ReflectionNamedType && $type->getName() === Request::class) {
                array_unshift($args, $request);
            }

            return $controller->{$method}(...$args);
        }

        if (is_callable($callback)) {
            return $callback(...$params);
        }

        throw new \RuntimeException('Invalid route callback.');
    }
}
