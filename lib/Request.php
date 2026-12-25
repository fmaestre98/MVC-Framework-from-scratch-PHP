<?php

declare(strict_types=1);

namespace Lib;

class Request
{
    /** @param array<string, mixed> $server */
    /** @param array<string, mixed> $request */
    /** @param array<string, mixed> $cookies */
    public function __construct(
        private array $server,
        private array $request,
        private array $cookies,
        private ?string $rawBody = null,
    ) {
    }

    public static function capture(): self
    {
        $rawBody = file_get_contents('php://input');

        return new self($_SERVER, $_REQUEST, $_COOKIE, $rawBody === false ? null : $rawBody);
    }

    /**
     * @param array<string, mixed> $request
     * @param array<string, mixed> $server
     * @param array<string, mixed> $cookies
     */
    public static function fake(
        string $method,
        string $uri,
        array $request = [],
        array $server = [],
        array $cookies = [],
        ?string $rawBody = null,
    ): self {
        $server = array_merge([
            'REQUEST_METHOD' => strtoupper($method),
            'REQUEST_URI' => $uri,
            'SCRIPT_NAME' => '/index.php',
        ], $server);

        return new self($server, $request, $cookies, $rawBody);
    }

    public function method(): string
    {
        $method = strtoupper((string) ($this->server['REQUEST_METHOD'] ?? 'GET'));
        $override = $this->input('_method');
        if (is_string($override) && $override !== '') {
            $method = strtoupper($override);
        }

        return $method;
    }

    public function path(): string
    {
        $uri = $this->server['REQUEST_URI'] ?? '/';
        if (!is_string($uri) || $uri === '') {
            $uri = '/';
        }

        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }

        $path = rawurldecode($path);
        $path = '/' . trim($path, '/');

        $scriptName = dirname((string) ($this->server['SCRIPT_NAME'] ?? '/index.php'));
        if ($scriptName !== '/' && $scriptName !== '\\' && $scriptName !== '.') {
            $prefix = '/' . trim($scriptName, '/');
            if (str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix)) ?: '/';
            }
        }

        return $path === '' ? '/' : $path;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $this->request)) {
            return $this->request[$key];
        }

        $json = $this->json();
        if (array_key_exists($key, $json)) {
            return $json[$key];
        }

        return $default;
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        return array_merge($this->json(), $this->request);
    }

    /** @return array<string, mixed> */
    public function json(): array
    {
        if ($this->rawBody === null || trim($this->rawBody) === '') {
            return [];
        }

        $decoded = json_decode($this->rawBody, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function cookie(string $key, mixed $default = null): mixed
    {
        return $this->cookies[$key] ?? $default;
    }

    public function header(string $name, mixed $default = null): mixed
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        if ($name === 'Content-Type') {
            $key = 'CONTENT_TYPE';
        }

        return $this->server[$key] ?? $default;
    }

    public function wantsJson(): bool
    {
        $accept = (string) $this->header('Accept', '');
        $contentType = (string) ($this->server['CONTENT_TYPE'] ?? '');

        return str_contains($accept, 'application/json')
            || str_contains($contentType, 'application/json');
    }

    public function ip(): string
    {
        return (string) ($this->server['REMOTE_ADDR'] ?? '');
    }
}
