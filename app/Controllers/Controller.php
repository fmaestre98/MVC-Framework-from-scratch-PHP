<?php

declare(strict_types=1);

namespace App\Controllers;

use Lib\Response;
use Lib\View;

class Controller
{
    /** @param array<string, mixed> $data */
    protected function view(string $route, array $data = [], ?string $layout = 'layouts.main'): Response
    {
        try {
            return Response::html(View::render($route, $data, $layout));
        } catch (\RuntimeException) {
            return Response::html(View::render('errors.404', ['title' => 'Not found']), 404);
        }
    }

    protected function json(mixed $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    protected function redirect(string $to, int $status = 302): Response
    {
        return Response::redirect($to, $status);
    }
}
