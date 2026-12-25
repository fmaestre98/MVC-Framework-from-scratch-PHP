<?php

declare(strict_types=1);

namespace Lib;

class Logger
{
    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    private static function write(string $level, string $message, array $context): void
    {
        $line = sprintf(
            '[%s] %s: %s%s',
            date('c'),
            $level,
            $message,
            $context === [] ? '' : ' ' . json_encode($context, JSON_UNESCAPED_SLASHES),
        );

        error_log($line);

        $logFile = (defined('ROOT_DIR') ? ROOT_DIR : dirname(__DIR__) . '/') . 'storage/logs/app.log';
        $dir = dirname($logFile);
        if (is_dir($dir) && is_writable($dir)) {
            file_put_contents($logFile, $line . PHP_EOL, FILE_APPEND);
        }
    }
}
