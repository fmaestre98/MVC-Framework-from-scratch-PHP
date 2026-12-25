<?php

declare(strict_types=1);

namespace App\Middleware;

use Lib\Request;
use Lib\Response;
use Lib\Session;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): mixed
    {
        if (Session::get('user_id')) {
            return $next();
        }

        if ($request->wantsJson()) {
            return Response::json(['message' => 'Unauthenticated.'], 401);
        }

        return Response::redirect('/login');
    }
}
