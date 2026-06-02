<?php
declare(strict_types=1);

namespace App\Repositories;

use Core\Database\Findable;
use Core\Database\Persistable;

interface ContactRepositoryInterface extends Findable, Persistable
{
    // ContactController::index() calls this when a search query is present.
    public function search(string $query): array;

    // HomeController::index() calls this to build dashboard counts.
    public function totals(): array;
}
