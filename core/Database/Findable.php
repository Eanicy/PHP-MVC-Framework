<?php
declare(strict_types=1);

namespace Core\Database;

interface Findable
{
    // Return every row for a repository/model; ContactController::index() uses this.
    public function all(): array;

    // Return one row by id or null; show/edit/update paths use this.
    public function find(int|string $id): ?array;
}
