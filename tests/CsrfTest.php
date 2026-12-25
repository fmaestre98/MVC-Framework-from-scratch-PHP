<?php

declare(strict_types=1);

namespace Tests;

use App\Middleware\CsrfMiddleware;
use Lib\Csrf;
use Lib\Request;
use Lib\Route;
use Lib\Session;
use PHPUnit\Framework\TestCase;

class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
        Route::reset();
        Route::aliasMiddleware('csrf', CsrfMiddleware::class);
    }

    public function testGeneratesAndValidatesToken(): void
    {
        $token = Csrf::token();

        $this->assertNotSame('', $token);
        $this->assertTrue(Csrf::validate($token));
        $this->assertFalse(Csrf::validate('invalid'));
    }

    public function testMiddlewareRejectsPostWithoutToken(): void
    {
        Route::post('/submit', static fn () => 'saved')->middleware('csrf');

        $response = Route::dispatch(Request::fake('POST', '/submit'));

        $this->assertSame(419, $response->status());
    }

    public function testMiddlewareAllowsPostWithToken(): void
    {
        $token = Csrf::token();
        Route::post('/submit', static fn () => 'saved')->middleware('csrf');

        $response = Route::dispatch(Request::fake('POST', '/submit', ['_token' => $token]));

        $this->assertSame(200, $response->status());
        $this->assertSame('saved', $response->content());
    }

    public function testAcceptsTokenFromHeader(): void
    {
        $token = Csrf::token();
        $request = Request::fake('POST', '/submit', [], ['HTTP_X_CSRF_TOKEN' => $token]);

        $this->assertSame($token, Csrf::fromRequest($request));
        $this->assertTrue(Csrf::validate(Csrf::fromRequest($request)));
        Session::set('_csrf_token', $token);
    }
}
