<?php
declare(strict_types=1);

namespace Core\Database;

interface Findable
{
    
    public function all(): array;

    
    public function find(int|string $id): ?array;
}
