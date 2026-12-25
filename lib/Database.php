<?php

declare(strict_types=1);

namespace Lib;

use PDO;

class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = Config::file('database');
        $driver = (string) $config['connection'];

        if ($driver === 'sqlite') {
            $database = (string) $config['database'];
            self::$connection = new PDO('sqlite:' . $database);
        } else {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $config['host'],
                $config['port'],
                $config['database'],
            );
            self::$connection = new PDO($dsn, (string) $config['username'], (string) $config['password']);
        }

        self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return self::$connection;
    }

    public static function driver(): string
    {
        return (string) Config::get('database', 'connection', 'mysql');
    }

    public static function disconnect(): void
    {
        self::$connection = null;
    }
}
