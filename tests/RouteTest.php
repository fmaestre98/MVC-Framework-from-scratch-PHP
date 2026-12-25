<?php

declare(strict_types=1);

namespace Tests;

use Lib\Request;
use Lib\Route;
use PHPUnit\Framework\TestCase;

class RouteTest extends TestCase
{
    protected function setUp(): void
    {
        Route::reset();
    }

    public function testMatchesRouteWithQueryString(): void
    {
        Route::get('/users', static fn () => 'ok');

        $response = Route::dispatch(Request::fake('GET', '/users?x=1'));

        $this->assertSame(200, $response->status());
        $this->assertSame('ok', $response->content());
    }

    public function testCapturesNumericAndDashedParameters(): void
    {
        Route::get('/users/:id', static fn (string $id) => $id);

        $response = Route::dispatch(Request::fake('GET', '/users/user-12'));

        $this->assertSame('user-12', $response->content());
    }

    public function testReturns404ForUnknownRoute(): void
    {
        Route::get('/', static fn () => 'home');

        $response = Route::dispatch(Request::fake('GET', '/missing'));

        $this->assertSame(404, $response->status());
        $this->assertStringContainsString('404', $response->content());
    }

    public function testSupportsPutPatchAndDelete(): void
    {
        Route::put('/items/:id', static fn (string $id) => 'put-' . $id);
        Route::patch('/items/:id', static fn (string $id) => 'patch-' . $id);
        Route::delete('/items/:id', static fn (string $id) => 'delete-' . $id);

        $this->assertSame('put-9', Route::dispatch(Request::fake('PUT', '/items/9'))->content());
        $this->assertSame('patch-9', Route::dispatch(Request::fake('PATCH', '/items/9'))->content());
        $this->assertSame('delete-9', Route::dispatch(Request::fake('DELETE', '/items/9'))->content());
    }

    public function testHeadUsesGetRoute(): void
    {
        Route::get('/health', static fn () => 'ok');

        $response = Route::dispatch(Request::fake('HEAD', '/health'));

        $this->assertSame(200, $response->status());
        $this->assertSame('ok', $response->content());
    }

    public function testJsonEncodesArrayResponses(): void
    {
        Route::get('/payload', static fn () => ['ok' => true]);

        $response = Route::dispatch(Request::fake('GET', '/payload'));

        $this->assertSame('application/json; charset=UTF-8', $response->headers()['Content-Type']);
        $this->assertSame('{"ok":true}', $response->content());
    }
}
