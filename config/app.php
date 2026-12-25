<?php

declare(strict_types=1);

use Lib\Env;

return [
    'name' => Env::get('APP_NAME', 'MVC Framework'),
    'env' => Env::get('APP_ENV', 'local'),
    'debug' => (bool) Env::get('APP_DEBUG', false),
    'url' => Env::get('APP_URL', 'http://localhost:8080'),
    'session_secure' => (bool) Env::get('SESSION_SECURE', false),
];
