<?php

declare(strict_types=1);

namespace Lib;

class Cookie
{
    public static function set(
        string $name,
        string $value,
        int $expire = 0,
        bool $httpOnly = true,
        string $path = '/',
        string $sameSite = 'Lax',
    ): void {
        setcookie($name, $value, [
            'expires' => $expire,
            'path' => $path,
            'secure' => self::isSecureConnection(),
            'httponly' => $httpOnly,
            'samesite' => $sameSite,
        ]);
    }

    public static function delete(string $name, string $path = '/'): void
    {
        self::set($name, '', time() - 3600, true, $path);
    }

    public static function isSecureConnection(): bool
    {
        $config = defined('ROOT_DIR')
            ? Config::file('app')
            : ['session_secure' => false, 'env' => 'local'];

        if (!empty($config['session_secure'])) {
            return true;
        }

        if (($config['env'] ?? 'local') === 'local' || ($config['env'] ?? '') === 'testing') {
            return false;
        }

        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
            return true;
        }

        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return true;
        }

        $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
        $hostname = str_contains($host, ':') ? strstr($host, ':', true) : $host;

        return !in_array($hostname, ['localhost', '127.0.0.1'], true);
    }
}
