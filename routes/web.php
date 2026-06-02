<?php
declare(strict_types=1);

// These controller classes are resolved by Core\Http\Dispatcher after the router matches a request.
use App\Controllers\HomeController;
use App\Controllers\ContactController;

// GET / is called from the browser's home link and shows dashboard totals.
$router->get('/',                      [HomeController::class,    'index']);

// GET /contacts lists or searches contacts through ContactController::index().
$router->get('/contacts',              [ContactController::class, 'index']);
// GET /contacts/create renders the blank create form through ContactController::create().
$router->get('/contacts/create',       [ContactController::class, 'create']);
// POST /contacts receives the create form and stores a contact through ContactController::store().
$router->post('/contacts',             [ContactController::class, 'store']);
// GET /contacts/{id} shows one contact; {id} is passed into ContactController::show().
$router->get('/contacts/{id}',         [ContactController::class, 'show']);
// GET /contacts/{id}/edit renders the edit form for one contact.
$router->get('/contacts/{id}/edit',    [ContactController::class, 'edit']);
// PUT /contacts/{id} receives the edit form; HttpMethod::fromRequest() supports _method=PUT from HTML forms.
$router->put('/contacts/{id}',         [ContactController::class, 'update']);
// DELETE /contacts/{id} deletes a contact; HTML forms reach this route with _method=DELETE.
$router->delete('/contacts/{id}',      [ContactController::class, 'destroy']);
