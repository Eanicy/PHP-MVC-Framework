<?php
declare(strict_types=1);

namespace Core\Database;

use PDO;
use PDOStatement;

class Connection
{
    // Lazy PDO instance; created on first pdo() call and reused afterwards.
    private ?PDO $pdo;

    public function __construct(
        // Driver that knows how to connect to the configured database engine.
        private DatabaseDriver $driver,
        // Connection settings from config/database.php for the selected engine.
        private array $config
    ) {
        // Delay opening the database connection until code actually needs it.
        $this->pdo = null;
    }

    // Returns the shared PDO object; models, migrator, and query builder reach SQL through this.
    public function pdo(): PDO
    {
        // Connect only once per Connection instance.
        if ($this->pdo === null) {
            $this->pdo = $this->driver->connect($this->config);
        }
        // Return the active PDO object.
        return $this->pdo;
    }

    // Prepares and executes SQL with bindings; QueryBuilder and Contact model use this.
    public function run(string $sql, array $bindings = []): PDOStatement
    {
        // Prepare SQL so values can be bound safely instead of interpolated.
        $statement = $this->pdo()->prepare($sql);
        // Execute the prepared statement with the supplied values.
        $statement->execute($bindings);
        // Return the statement so callers can fetch rows or row counts.
        return $statement;
    }

    // Runs a SELECT and returns every row as associative arrays.
    public function selectAll(string $sql, array $bindings = []): array
    {
        // Execute the SQL through the shared run() helper.
        $statement = $this->run($sql, $bindings);
        // Fetch all rows using the driver's PDO::FETCH_ASSOC default.
        return $statement->fetchAll();
    }

    // Runs a SELECT and returns the first row or null.
    public function selectOne(string $sql, array $bindings = []): ?array
    {
        // Execute the SQL through the shared run() helper.
        $statement = $this->run($sql, $bindings);
        // Fetch one row from the result set.
        $row = $statement->fetch();

        // PDO returns false when there are no rows.
        if ($row === false) {
            return null;
        }
        // Return the associative row to the caller.
        return $row;
    }

    // Returns the most recent generated id; QueryBuilder::insert() calls this.
    public function lastInsertId(): string
    {
        // Delegate to PDO because the driver/database owns generated primary keys.
        return $this->pdo()->lastInsertId();
    }
}
