<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/app.php';
require_once ROOT_DIR . 'routes/web.php';

Lib\Route::dispatch()->send();
