<?php
declare(strict_types=1);

namespace App\Repositories;

use Core\Database\Findable;
use Core\Database\Persistable;

interface ContactRepositoryInterface extends Findable, Persistable
{
    

    public function search(string $query): array;

    

    public function totals(): array;
}
