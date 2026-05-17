<?php
declare(strict_types=1);

namespace Core\Database;

use PDO;
use RuntimeException;

class Migrator
{
    private Connection $connection;
    private string $schemaPath;

    public function __construct(Connection $connection, string $schemaPath)
    {
        $this->connection = $connection;
        $this->schemaPath = $schemaPath;
    }

    

    public function ensureMigrated(): bool
    {
        $schema = $this->loadSchema();

        if ($this->tableExists($schema['table'])) {
            return false;
        }

        $this->runCreateTable($schema);

        if (!empty($schema['seed'])) {
            $this->seed($schema['table'], $schema['seed']);
        }

        return true;
    }

    

    public function runFresh(): array
    {
        $schema = $this->loadSchema();

        $this->runCreateTable($schema);

        $existingCount = $this->countRows($schema['table']);

        $seededCount = 0;
        if ($existingCount === 0 && !empty($schema['seed'])) {
            $seededCount = $this->seed($schema['table'], $schema['seed']);
        }

        return [
            'driver' => $this->driverName(),
            'table'  => $schema['table'],
            'seeded' => $seededCount,
        ];
    }

    

    private function loadSchema(): array
    {
        if (!is_file($this->schemaPath)) {
            throw new RuntimeException("Schema file not found at {$this->schemaPath}");
        }

        $schema = require $this->schemaPath;

        if (!is_array($schema) || !isset($schema['table'], $schema['create'])) {
            throw new RuntimeException('Schema file must return [table, create, seed?].');
        }

        return $schema;
    }

    private function runCreateTable(array $schema): void
    {
        $driver = $this->driverName();

        if (!isset($schema['create'][$driver])) {
            throw new RuntimeException("No schema defined for driver [$driver].");
        }

        $createSql = $schema['create'][$driver];
        $this->connection->pdo()->exec($createSql);
    }

    

    private function seed(string $table, array $rows): int
    {
        $now    = date('Y-m-d H:i:s');
        $count  = 0;

        $sql = "INSERT INTO {$table}
                    (name, email, phone, company, notes, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        foreach ($rows as $row) {
            $bindings = [
                $row[0], 
                $row[1], 
                $row[2], 
                $row[3], 
                $row[4], 
                $now,
                $now,
            ];
            $this->connection->run($sql, $bindings);
            $count++;
        }

        return $count;
    }

    private function countRows(string $table): int
    {
        $row = $this->connection->selectOne("SELECT COUNT(*) AS c FROM {$table}");
        if ($row === null) {
            return 0;
        }
        return (int) $row['c'];
    }

    private function tableExists(string $tableName): bool
    {
        $driver = $this->driverName();

        if ($driver === 'sqlite') {
            $row = $this->connection->selectOne(
                "SELECT name FROM sqlite_master WHERE type = 'table' AND name = ?",
                [$tableName]
            );
            return $row !== null;
        }

        if ($driver === 'mysql') {
            $row = $this->connection->selectOne(
                "SELECT table_name FROM information_schema.tables
                 WHERE table_schema = DATABASE() AND table_name = ?",
                [$tableName]
            );
            return $row !== null;
        }

        return false;
    }

    private function driverName(): string
    {
        return $this->connection->pdo()->getAttribute(PDO::ATTR_DRIVER_NAME);
    }
}
