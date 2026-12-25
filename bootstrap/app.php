<?php

declare(strict_types=1);

use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use Lib\Config;
use Lib\Env;
use Lib\Logger;
use Lib\Route;
use Lib\Session;
use Lib\View;

define('ROOT_DIR', dirname(__DIR__) . '/');

require_once ROOT_DIR . 'autoloader.php';

Env::load(ROOT_DIR . '.env');

$config = Config::file('app');

ini_set('display_errors', $config['debug'] ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

set_exception_handler(static function (Throwable $exception) use ($config): void {
    Logger::error($exception->getMessage(), [
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
    ]);

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }

    echo View::render('errors.500', [
        'title' => 'Server error',
        'message' => $config['debug'] ? $exception->getMessage() : 'Something went wrong.',
    ]);
});

if (PHP_SAPI !== 'cli') {
    Session::start();
}

Route::aliasMiddleware('csrf', CsrfMiddleware::class);
Route::aliasMiddleware('auth', AuthMiddleware::class);
