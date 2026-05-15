<?php
declare(strict_types=1);

namespace App\Controllers;

use Core\Http\Response;
use Core\View\Engine;

final class HomeController
{
    public function __construct(private readonly Engine $view) {}

    public function index(): Response
    {
        return Response::html($this->view->render('home'));
    }
}
