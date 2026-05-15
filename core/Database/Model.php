<?php
declare(strict_types=1);

namespace Core\Database;

abstract class Model implements Findable, Persistable
{
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct(protected readonly Connection $connection) {}

    protected function query(): QueryBuilder
    {
        return new QueryBuilder($this->connection, $this->table);
    }

    public function all(): array
    {
        return $this->query()->orderBy($this->primaryKey, 'DESC')->get();
    }

    public function find(int|string $id): ?array
    {
        return $this->query()->where($this->primaryKey, '=', $id)->first();
    }

    public function create(array $data): int|string
    {
        return $this->query()->insert($data);
    }

    public function update(int|string $id, array $data): bool
    {
        return $this->query()->where($this->primaryKey, '=', $id)->update($data) > 0;
    }

    public function delete(int|string $id): bool
    {
        return $this->query()->where($this->primaryKey, '=', $id)->delete() > 0;
    }
}
