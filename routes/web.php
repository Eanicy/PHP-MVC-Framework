<?php
declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\ContactController;

$router->get('/',                      [HomeController::class,    'index']);

$router->get('/contacts',              [ContactController::class, 'index']);
$router->get('/contacts/create',       [ContactController::class, 'create']);
$router->post('/contacts',             [ContactController::class, 'store']);
$router->get('/contacts/{id}',         [ContactController::class, 'show']);
$router->get('/contacts/{id}/edit',    [ContactController::class, 'edit']);
$router->put('/contacts/{id}',         [ContactController::class, 'update']);
$router->delete('/contacts/{id}',      [ContactController::class, 'destroy']);
