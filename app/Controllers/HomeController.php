<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ContactRepositoryInterface;
use Core\Http\Response;
use Core\View\Engine;

class HomeController
{
    private Engine $view;
    private ContactRepositoryInterface $contacts;

    public function __construct(Engine $view, ContactRepositoryInterface $contacts)
    {
        $this->view     = $view;
        $this->contacts = $contacts;
    }

    public function index(): Response
    {
        $totals = $this->contacts->totals();

        $html = $this->view->render('home', [
            'totals' => $totals,
        ]);

        return Response::html($html);
    }
}
