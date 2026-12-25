<?php

declare(strict_types=1);

namespace App\Middleware;

use Lib\Csrf;
use Lib\Request;
use Lib\Response;
use Lib\Session;
use Lib\View;

class CsrfMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): mixed
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next();
        }

        if (Csrf::validate(Csrf::fromRequest($request))) {
            return $next();
        }

        if ($request->wantsJson()) {
            return Response::json(['message' => 'Invalid CSRF token.'], 419);
        }

        Session::flash('errors', ['csrf' => ['Invalid CSRF token.']]);
        return Response::html(View::render('errors.500', [
            'title' => 'Invalid CSRF token',
            'message' => 'The form token is missing or expired. Go back and try again.',
        ]), 419);
    }
}
