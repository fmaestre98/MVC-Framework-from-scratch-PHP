<?php

declare(strict_types=1);

use App\Models\User;
use Lib\Database;

return new class {
    public function up(): void
    {
        Database::connection()->exec(User::createTableSql());
    }
};
