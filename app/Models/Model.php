<?php

declare(strict_types=1);

namespace App\Models;

use Lib\Database;

abstract class Model
{
    public static string $tableName = '';

    /** @var array<string, string> */
    public static array $schema = [];

    /** @var list<string> */
    public static array $fillable = [];

    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        $statement = Database::connection()->query('SELECT * FROM ' . static::table());
        return $statement === false ? [] : $statement->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function find(int|string $id): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT * FROM ' . static::table() . ' WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /** @return list<array<string, mixed>> */
    public static function where(string $column, mixed $value): array
    {
        static::assertColumn($column);
        $statement = Database::connection()->prepare(
            'SELECT * FROM ' . static::table() . ' WHERE ' . $column . ' = :value'
        );
        $statement->execute(['value' => $value]);

        return $statement->fetchAll();
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        $payload = static::filterFillable($data);
        $columns = array_keys($payload);
        $placeholders = array_map(static fn (string $column): string => ':' . $column, $columns);

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            static::table(),
            implode(', ', $columns),
            implode(', ', $placeholders),
        );

        $statement = Database::connection()->prepare($sql);
        $statement->execute($payload);

        return (int) Database::connection()->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public static function update(int|string $id, array $data): bool
    {
        $payload = static::filterFillable($data);
        $assignments = [];
        foreach (array_keys($payload) as $column) {
            $assignments[] = $column . ' = :' . $column;
        }

        $payload['id'] = $id;
        $sql = sprintf(
            'UPDATE %s SET %s WHERE id = :id',
            static::table(),
            implode(', ', $assignments),
        );

        $statement = Database::connection()->prepare($sql);
        return $statement->execute($payload);
    }

    public static function delete(int|string $id): bool
    {
        $statement = Database::connection()->prepare(
            'DELETE FROM ' . static::table() . ' WHERE id = :id'
        );

        return $statement->execute(['id' => $id]);
    }

    public static function createTableSql(): string
    {
        $columns = [];
        foreach (static::$schema as $column => $type) {
            $columns[] = $column . ' ' . static::columnType($type);
        }

        return 'CREATE TABLE IF NOT EXISTS ' . static::table() . ' (' . implode(', ', $columns) . ')';
    }

    protected static function table(): string
    {
        $table = static::$tableName;
        if ($table === '' || preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $table) !== 1) {
            throw new \RuntimeException('Invalid table name on ' . static::class);
        }

        return $table;
    }

    /** @param array<string, mixed> $data */
    /** @return array<string, mixed> */
    protected static function filterFillable(array $data): array
    {
        if (static::$fillable === []) {
            return $data;
        }

        return array_intersect_key($data, array_flip(static::$fillable));
    }

    protected static function assertColumn(string $column): void
    {
        if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $column) !== 1) {
            throw new \RuntimeException('Invalid column name.');
        }
    }

    protected static function columnType(string $type): string
    {
        if (Database::driver() !== 'sqlite') {
            return $type;
        }

        $normalized = strtoupper($type);
        if (str_contains($normalized, 'AUTO_INCREMENT')) {
            return 'INTEGER PRIMARY KEY AUTOINCREMENT';
        }

        return $type;
    }
}
