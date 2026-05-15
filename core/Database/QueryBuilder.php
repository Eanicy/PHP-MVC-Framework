<?php
declare(strict_types=1);

namespace Core\Database;

final class QueryBuilder
{
    private array $wheres = [];
    private array $bindings = [];
    private ?string $orderBy = null;
    private ?int $limit = null;

    public function __construct(
        private readonly Connection $connection,
        private readonly string $table,
    ) {}

    public function where(string $column, string $operator, mixed $value): self
    {
        $this->wheres[] = "$column $operator ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $this->orderBy = "$column $direction";
        return $this;
    }

    public function limit(int $n): self
    {
        $this->limit = $n;
        return $this;
    }

    public function get(): array
    {
        $sql = "SELECT * FROM {$this->table}" . $this->buildWhere();
        if ($this->orderBy !== null) $sql .= " ORDER BY {$this->orderBy}";
        if ($this->limit !== null)   $sql .= " LIMIT {$this->limit}";
        return $this->connection->selectAll($sql, $this->bindings);
    }

    public function first(): ?array
    {
        $this->limit = 1;
        $rows = $this->get();
        return $rows[0] ?? null;
    }

    public function insert(array $data): string
    {
        $cols = array_keys($data);
        $placeholders = implode(',', array_fill(0, count($cols), '?'));
        $sql = "INSERT INTO {$this->table} (" . implode(',', $cols) . ") VALUES ($placeholders)";
        $this->connection->run($sql, array_values($data));
        return $this->connection->lastInsertId();
    }

    public function update(array $data): int
    {
        $set = implode(', ', array_map(fn($c) => "$c = ?", array_keys($data)));
        $sql = "UPDATE {$this->table} SET $set" . $this->buildWhere();
        $stmt = $this->connection->run($sql, [...array_values($data), ...$this->bindings]);
        return $stmt->rowCount();
    }

    public function delete(): int
    {
        $sql = "DELETE FROM {$this->table}" . $this->buildWhere();
        return $this->connection->run($sql, $this->bindings)->rowCount();
    }

    private function buildWhere(): string
    {
        return $this->wheres ? ' WHERE ' . implode(' AND ', $this->wheres) : '';
    }
}
