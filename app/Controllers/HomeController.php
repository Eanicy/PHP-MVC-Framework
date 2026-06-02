<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ContactRepositoryInterface;
use Core\Http\Response;
use Core\View\Engine;

class HomeController
{
    // View engine injected by the container; used to render app/Views/home.php.
    private Engine $view;
    // Contact repository injected as ContactRepositoryInterface and implemented by App\Models\Contact.
    private ContactRepositoryInterface $contacts;

    public function __construct(Engine $view, ContactRepositoryInterface $contacts)
    {
        // Store the renderer for later use in index().
        $this->view     = $view;
        // Store the contact data access object for dashboard totals.
        $this->contacts = $contacts;
    }

    // Handles GET / from routes/web.php and returns the dashboard page.
    public function index(): Response
    {
        // Ask the repository/model for contact counts displayed on the home cards.
        $totals = $this->contacts->totals();

        // Render app/Views/home.php with the totals array available as $totals.
        $html = $this->view->render('home', [
            'totals' => $totals,
        ]);

        // Wrap the rendered HTML in a Response so Application::run() can send it.
        return Response::html($html);
    }
}
