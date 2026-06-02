<?php
declare(strict_types=1);

namespace Core\Database;

use PDO;
use RuntimeException;

class Migrator
{
    public function __construct(
        // Database connection used to inspect tables, create schema, and seed rows.
        private Connection $connection,
        // Path to database/schema.php, supplied by Application::registerCoreBindings().
        private string $schemaPath
    ) {}

    // Application::run() calls this before routing so the contacts table exists.
    public function ensureMigrated(): bool
    {
        // Load and validate the schema array.
        $schema = $this->loadSchema();

        // If the table already exists, nothing needs to be created or seeded.
        if ($this->tableExists($schema['table'])) {
            return false;
        }

        // Create the table using the SQL for the active database driver.
        $this->runCreateTable($schema);

        // Seed initial rows when the schema provides them.
        if (!empty($schema['seed'])) {
            $this->seed($schema['table'], $schema['seed']);
        }

        // Report that this call performed migration work.
        return true;
    }

    // Loads database/schema.php and checks that required keys are present.
    private function loadSchema(): array
    {
        // Fail clearly when the schema file path is wrong or missing.
        if (!is_file($this->schemaPath)) {
            throw new RuntimeException("Schema file not found at {$this->schemaPath}");
        }

        // Execute the schema file; it should return an array.
        $schema = require $this->schemaPath;

        // Require at least a table name and create SQL map.
        if (!is_array($schema) || !isset($schema['table'], $schema['create'])) {
            throw new RuntimeException('Schema file must return [table, create, seed?].');
        }

        // Return the validated schema to ensureMigrated().
        return $schema;
    }

    // Runs the CREATE TABLE SQL for the active driver.
    private function runCreateTable(array $schema): void
    {
        // Ask PDO which driver is active, such as sqlite or mysql.
        $driver = $this->driverName();

        // The schema must contain SQL for the active driver.
        if (!isset($schema['create'][$driver])) {
            throw new RuntimeException("No schema defined for driver [$driver].");
        }

        // Pull the correct CREATE TABLE statement.
        $createSql = $schema['create'][$driver];
        // Execute the schema statement directly because it has no user-supplied bindings.
        $this->connection->pdo()->exec($createSql);
    }

    // Inserts initial contacts after the table is created for the first time.
    private function seed(string $table, array $rows): int
    {
        // Use one timestamp for all seed rows created in this run.
        $now    = date('Y-m-d H:i:s');
        // Count inserted rows for a useful return value.
        $count  = 0;

        // Prepared INSERT used for every seed row.
        $sql = "INSERT INTO {$table}
                    (name, email, phone, company, notes, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        // Insert each row from database/schema.php.
        foreach ($rows as $row) {
            // Map positional seed values to the table columns in the INSERT statement.
            $bindings = [
                $row[0], 
                $row[1], 
                $row[2], 
                $row[3], 
                $row[4], 
                $now,
                $now,
            ];
            // Execute the prepared INSERT for this seed row.
            $this->connection->run($sql, $bindings);
            // Track how many rows were inserted.
            $count++;
        }

        // Return the number of seeded rows to the caller.
        return $count;
    }

    // Checks whether the target table exists; ensureMigrated() calls this to avoid duplicate setup.
    private function tableExists(string $tableName): bool
    {
        // Driver-specific metadata queries are selected by the active PDO driver name.
        $driver = $this->driverName();

        // SQLite stores table names in sqlite_master.
        if ($driver === 'sqlite') {
            $row = $this->connection->selectOne(
                "SELECT name FROM sqlite_master WHERE type = 'table' AND name = ?",
                [$tableName]
            );
            // A row means the table already exists.
            return $row !== null;
        }

        // MySQL stores table metadata in information_schema.tables.
        if ($driver === 'mysql') {
            $row = $this->connection->selectOne(
                "SELECT table_name FROM information_schema.tables
                 WHERE table_schema = DATABASE() AND table_name = ?",
                [$tableName]
            );
            // A row means the table already exists in the current database.
            return $row !== null;
        }

        // Unknown drivers are treated as not migrated.
        return false;
    }

    // Returns the active PDO driver name; migration code uses it to choose SQL.
    private function driverName(): string
    {
        // Ask PDO for the actual driver backing this connection.
        return $this->connection->pdo()->getAttribute(PDO::ATTR_DRIVER_NAME);
    }
}
