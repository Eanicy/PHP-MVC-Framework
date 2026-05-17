<?php
declare(strict_types=1);

namespace Core\Database;

class QueryBuilder
{
    private Connection $connection;
    private string $table;

    
    private array $wheres;

    
    private array $bindings;

    private ?string $orderBy;
    private ?int $limit;

    public function __construct(Connection $connection, string $table)
    {
        $this->connection = $connection;
        $this->table      = $table;
        $this->wheres     = [];
        $this->bindings   = [];
        $this->orderBy    = null;
        $this->limit      = null;
    }

    

    public function where(string $column, string $operator, mixed $value): self
    {
        $this->wheres[]   = "$column $operator ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $upper = strtoupper($direction);
        if ($upper === 'DESC') {
            $this->orderBy = "$column DESC";
        } else {
            $this->orderBy = "$column ASC";
        }
        return $this;
    }

    public function limit(int $n): self
    {
        $this->limit = $n;
        return $this;
    }

    

    public function get(): array
    {
        $sql = "SELECT * FROM {$this->table}" . $this->buildWhereClause();

        if ($this->orderBy !== null) {
            $sql .= " ORDER BY {$this->orderBy}";
        }
        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
        }

        return $this->connection->selectAll($sql, $this->bindings);
    }

    

    public function first(): ?array
    {
        $this->limit = 1;

        $rows = $this->get();
        if (count($rows) === 0) {
            return null;
        }
        return $rows[0];
    }

    

    public function insert(array $data): string
    {
        $columns      = array_keys($data);
        $values       = array_values($data);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = "INSERT INTO {$this->table} ("
             . implode(', ', $columns)
             . ") VALUES ("
             . implode(', ', $placeholders)
             . ")";

        $this->connection->run($sql, $values);
        return $this->connection->lastInsertId();
    }

    

    public function update(array $data): int
    {
        $assignments = [];
        foreach (array_keys($data) as $column) {
            $assignments[] = "$column = ?";
        }

        $sql = "UPDATE {$this->table} SET "
             . implode(', ', $assignments)
             . $this->buildWhereClause();

        
        $allBindings = array_merge(array_values($data), $this->bindings);

        $statement = $this->connection->run($sql, $allBindings);
        return $statement->rowCount();
    }

    

    public function delete(): int
    {
        $sql = "DELETE FROM {$this->table}" . $this->buildWhereClause();

        $statement = $this->connection->run($sql, $this->bindings);
        return $statement->rowCount();
    }

    

    private function buildWhereClause(): string
    {
        if (count($this->wheres) === 0) {
            return '';
        }
        return ' WHERE ' . implode(' AND ', $this->wheres);
    }
}
