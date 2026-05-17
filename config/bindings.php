<?php
declare(strict_types=1);

use App\Models\Contact;
use App\Repositories\ContactRepositoryInterface;

return [
    ContactRepositoryInterface::class => Contact::class,
];
