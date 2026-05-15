<?php
declare(strict_types=1);

namespace App\Models;

use App\Repositories\PostRepositoryInterface;
use Core\Database\Model;

final class Post extends Model implements PostRepositoryInterface
{
    protected string $table = 'posts';
}
