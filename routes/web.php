<?php
declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\PostController;

$router->get('/',                  [HomeController::class, 'index']);
$router->get('/posts',             [PostController::class, 'index']);
$router->get('/posts/create',      [PostController::class, 'create']);
$router->post('/posts',            [PostController::class, 'store']);
$router->get('/posts/{id}',        [PostController::class, 'show']);
$router->get('/posts/{id}/edit',   [PostController::class, 'edit']);
$router->put('/posts/{id}',        [PostController::class, 'update']);
$router->delete('/posts/{id}',     [PostController::class, 'destroy']);
