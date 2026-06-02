<?php
declare(strict_types=1);

namespace Core\Database;

abstract class Model implements Findable, Persistable
{
    // Child models set this to the database table they represent.
    protected string $table;

    // Primary key column used by find(), update(), and delete().
    protected string $primaryKey = 'id';

    // Shared database connection injected by the container.
    protected Connection $connection;

    public function __construct(Connection $connection)
    {
        // Store the connection for child models and CRUD helpers.
        $this->connection = $connection;
    }

    // Creates a QueryBuilder for the model's table; internal CRUD methods call this.
    protected function query(): QueryBuilder
    {
        // Pass the shared connection and the model's table into a fresh builder.
        return new QueryBuilder($this->connection, $this->table);
    }

    // Default list method required by Findable; child models may override it.
    public function all(): array
    {
        // Build a SELECT query ordered by newest primary key first.
        return $this->query()
            ->orderBy($this->primaryKey, 'DESC')
            ->get();
    }

    // Finds one row by primary key; ContactController::show/edit/update call this.
    public function find(int|string $id): ?array
    {
        // Add a WHERE primary_key = id condition and fetch the first row.
        return $this->query()
            ->where($this->primaryKey, '=', $id)
            ->first();
    }

    // Inserts a row; ContactController::store calls this through the repository interface.
    public function create(array $data): int|string
    {
        // Delegate INSERT generation to QueryBuilder and return the new primary key.
        return $this->query()->insert($data);
    }

    // Updates one row by primary key; ContactController::update calls this.
    public function update(int|string $id, array $data): bool
    {
        // Run UPDATE ... WHERE primary_key = id and capture affected-row count.
        $rowsAffected = $this->query()
            ->where($this->primaryKey, '=', $id)
            ->update($data);

        // Report whether a row was actually changed.
        return $rowsAffected > 0;
    }

    // Deletes one row by primary key; ContactController::destroy calls this.
    public function delete(int|string $id): bool
    {
        // Run DELETE ... WHERE primary_key = id and capture affected-row count.
        $rowsAffected = $this->query()
            ->where($this->primaryKey, '=', $id)
            ->delete();

        // Report whether a row was actually deleted.
        return $rowsAffected > 0;
    }
}
