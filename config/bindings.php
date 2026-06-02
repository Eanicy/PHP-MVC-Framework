<?php
declare(strict_types=1);

// The container reads this file during Application::boot() to know which concrete class satisfies an interface.
use App\Models\Contact;
use App\Repositories\ContactRepositoryInterface;

return [
    // When a controller asks for ContactRepositoryInterface, build App\Models\Contact as the repository.
    ContactRepositoryInterface::class => Contact::class,
];
