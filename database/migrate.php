<?php

declare(strict_types=1);

use App\Models\Model;
use Lib\Database;

require_once dirname(__DIR__) . '/bootstrap/app.php';

$pdo = Database::connection();
$driver = Database::driver();
$idColumn = $driver === 'sqlite'
    ? 'INTEGER PRIMARY KEY AUTOINCREMENT'
    : 'INT AUTO_INCREMENT PRIMARY KEY';

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS migrations (
        id ' . $idColumn . ',
        migration VARCHAR(255) NOT NULL,
        applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )'
);

$fromModels = in_array('--from-models', $argv, true);
if ($fromModels) {
    foreach (glob(ROOT_DIR . 'app/Models/*.php') ?: [] as $file) {
        require_once $file;
        $className = 'App\\Models\\' . basename($file, '.php');
        if (!is_subclass_of($className, Model::class) || $className::$schema === []) {
            continue;
        }

        $pdo->exec($className::createTableSql());
        echo "Table ensured from model {$className}.\n";
    }
}

$applied = $pdo->query('SELECT migration FROM migrations')?->fetchAll(PDO::FETCH_COLUMN) ?: [];
$files = glob(ROOT_DIR . 'database/migrations/*.php') ?: [];
sort($files);

foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $applied, true)) {
        echo "Already applied {$name}.\n";
        continue;
    }

    $migration = require $file;
    $migration->up();

    $statement = $pdo->prepare('INSERT INTO migrations (migration) VALUES (:migration)');
    $statement->execute(['migration' => $name]);
    echo "Applied {$name}.\n";
}
