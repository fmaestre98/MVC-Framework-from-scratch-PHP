<?php

declare(strict_types=1);

use Lib\Csrf;
use Lib\Env;
use Lib\Session;
use Lib\View;

function env(string $key, mixed $default = null): mixed
{
    return Env::get($key, $default);
}

function e(mixed $value): string
{
    return View::e($value);
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return Csrf::field();
}

function old(string $key, mixed $default = ''): mixed
{
    $old = Session::getFlash('old', []);
    if (is_array($old) && array_key_exists($key, $old)) {
        return $old[$key];
    }

    return $default;
}

function error(string $key): ?string
{
    $errors = Session::getFlash('errors', []);
    if (is_array($errors) && isset($errors[$key][0])) {
        return (string) $errors[$key][0];
    }

    return null;
}
