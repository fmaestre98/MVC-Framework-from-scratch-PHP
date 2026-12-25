<?php

declare(strict_types=1);

namespace Tests;

use Lib\Request;
use PHPUnit\Framework\TestCase;

class RequestTest extends TestCase
{
    public function testReadsInputFromRequestArray(): void
    {
        $request = Request::fake('POST', '/login', [
            'email' => 'demo@example.com',
        ]);

        $this->assertSame('demo@example.com', $request->input('email'));
        $this->assertSame('POST', $request->method());
        $this->assertSame('/login', $request->path());
    }

    public function testStripsQueryStringFromPath(): void
    {
        $request = Request::fake('GET', '/users?sort=name');

        $this->assertSame('/users', $request->path());
    }

    public function testSupportsMethodOverride(): void
    {
        $request = Request::fake('POST', '/users/1', ['_method' => 'DELETE']);

        $this->assertSame('DELETE', $request->method());
    }
}
