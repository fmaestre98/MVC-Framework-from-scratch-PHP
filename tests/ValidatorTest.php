<?php

declare(strict_types=1);

namespace Tests;

use Lib\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    public function testRequiredEmailAndLengthRules(): void
    {
        $validator = Validator::make(
            ['name' => 'A', 'email' => 'not-an-email'],
            [
                'name' => 'required|min:2',
                'email' => 'required|email',
                'password' => 'required',
            ],
        );

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors());
        $this->assertArrayHasKey('email', $validator->errors());
        $this->assertArrayHasKey('password', $validator->errors());
    }

    public function testPassesValidPayload(): void
    {
        $validator = Validator::make(
            [
                'name' => 'Demo',
                'email' => 'demo@example.com',
                'password' => 'secret1',
            ],
            [
                'name' => 'required|min:2|max:255',
                'email' => 'required|email',
                'password' => 'required|min:6',
            ],
        );

        $this->assertFalse($validator->fails());
        $this->assertSame('demo@example.com', $validator->validated()['email']);
    }
}
