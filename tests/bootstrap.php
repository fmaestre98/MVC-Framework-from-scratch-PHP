<?php

declare(strict_types=1);

define('ROOT_DIR', dirname(__DIR__) . '/');

require_once ROOT_DIR . 'autoloader.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
