<?php

declare(strict_types=1);

namespace Lib;

class Config
{
    /** @var array<string, array<string, mixed>> */
    private static array $files = [];

    /** @return array<string, mixed> */
    public static function file(string $name): array
    {
        if (!isset(self::$files[$name])) {
            $path = ROOT_DIR . 'config/' . $name . '.php';
            $config = require $path;
            self::$files[$name] = is_array($config) ? $config : [];
        }

        return self::$files[$name];
    }

    public static function get(string $name, string $key, mixed $default = null): mixed
    {
        return self::file($name)[$key] ?? $default;
    }

    public static function reset(): void
    {
        self::$files = [];
    }
}
