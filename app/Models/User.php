<?php

declare(strict_types=1);

namespace App\Models;

class User extends Model
{
    public static string $tableName = 'users';

    /** @var array<string, string> */
    public static array $schema = [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'name' => 'VARCHAR(255) NOT NULL',
        'email' => 'VARCHAR(255) NOT NULL UNIQUE',
        'password' => 'VARCHAR(255) NOT NULL',
    ];

    /** @var list<string> */
    public static array $fillable = ['name', 'email', 'password'];

    /** @return array<string, mixed>|null */
    public static function findByEmail(string $email): ?array
    {
        $rows = self::where('email', $email);
        return $rows[0] ?? null;
    }

    /** @param array<string, mixed> $user */
    public static function publicAttributes(array $user): array
    {
        unset($user['password']);
        return $user;
    }
}
