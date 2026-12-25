<?php

declare(strict_types=1);

namespace Tests;

use App\Models\User;
use Lib\Database;
use PHPUnit\Framework\TestCase;

class ModelTest extends TestCase
{
    protected function setUp(): void
    {
        Database::disconnect();
        $_ENV['DB_CONNECTION'] = 'sqlite';
        $_ENV['DB_DATABASE'] = ':memory:';
        putenv('DB_CONNECTION=sqlite');
        putenv('DB_DATABASE=:memory:');

        Database::connection()->exec(User::createTableSql());
    }

    protected function tearDown(): void
    {
        Database::disconnect();
    }

    public function testCreatesFindsAndDeletesUsers(): void
    {
        $id = User::create([
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'password' => password_hash('password', PASSWORD_DEFAULT),
        ]);

        $user = User::find($id);
        $this->assertNotNull($user);
        $this->assertSame('Ada', $user['name']);

        $byEmail = User::findByEmail('ada@example.com');
        $this->assertNotNull($byEmail);

        User::update($id, ['name' => 'Ada Lovelace']);
        $this->assertSame('Ada Lovelace', User::find($id)['name'] ?? null);

        User::delete($id);
        $this->assertNull(User::find($id));
        $this->assertSame([], User::all());
    }
}
