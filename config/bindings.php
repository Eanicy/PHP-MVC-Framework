<?php
declare(strict_types=1);

use App\Models\Post;
use App\Repositories\PostRepositoryInterface;

return [
    PostRepositoryInterface::class => Post::class,
];
