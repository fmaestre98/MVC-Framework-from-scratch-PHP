<?php

declare(strict_types=1);

use App\Models\User;

return new class {
    public function up(): void
    {
        if (User::findByEmail('demo@example.com') !== null) {
            return;
        }

        User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => password_hash('password', PASSWORD_DEFAULT),
        ]);
    }
};
