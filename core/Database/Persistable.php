<?php
declare(strict_types=1);

namespace Core\Database;

interface Persistable
{
    // Insert a row and return its generated id; used by create workflows.
    public function create(array $data): int|string;

    // Update one row by id and report whether any row changed.
    public function update(int|string $id, array $data): bool;

    // Delete one row by id and report whether any row was removed.
    public function delete(int|string $id): bool;
}
