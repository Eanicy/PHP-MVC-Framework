<?php
declare(strict_types=1);

namespace Core\Database;

use PDO;
use PDOStatement;

class Connection
{
    private DatabaseDriver $driver;
    private array $config;

    

    private ?PDO $pdo;

    public function __construct(DatabaseDriver $driver, array $config)
    {
        $this->driver = $driver;
        $this->config = $config;
        $this->pdo    = null;
    }

    

    public function pdo(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = $this->driver->connect($this->config);
        }
        return $this->pdo;
    }

    

    public function run(string $sql, array $bindings = []): PDOStatement
    {
        $statement = $this->pdo()->prepare($sql);
        $statement->execute($bindings);
        return $statement;
    }

    

    public function selectAll(string $sql, array $bindings = []): array
    {
        $statement = $this->run($sql, $bindings);
        return $statement->fetchAll();
    }

    

    public function selectOne(string $sql, array $bindings = []): ?array
    {
        $statement = $this->run($sql, $bindings);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }
        return $row;
    }

    

    public function lastInsertId(): string
    {
        return $this->pdo()->lastInsertId();
    }
}
