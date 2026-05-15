<?php
declare(strict_types=1);

namespace Core\Database;

use PDO;
use PDOStatement;

final class Connection
{
    private ?PDO $pdo = null;

    public function __construct(
        private readonly DatabaseDriver $driver,
        private readonly array $config,
    ) {}

    public function pdo(): PDO
    {
        return $this->pdo ??= $this->driver->connect($this->config);
    }

    public function run(string $sql, array $bindings = []): PDOStatement
    {
        $stmt = $this->pdo()->prepare($sql);
        $stmt->execute($bindings);
        return $stmt;
    }

    public function selectAll(string $sql, array $bindings = []): array
    {
        return $this->run($sql, $bindings)->fetchAll();
    }

    public function selectOne(string $sql, array $bindings = []): ?array
    {
        $row = $this->run($sql, $bindings)->fetch();
        return $row === false ? null : $row;
    }

    public function lastInsertId(): string
    {
        return $this->pdo()->lastInsertId();
    }
}
