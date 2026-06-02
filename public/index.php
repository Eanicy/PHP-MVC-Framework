<?php
declare(strict_types=1);

// Load Composer's autoloader so classes under App\ and Core\ can be found when the framework boots.
require __DIR__ . '/../vendor/autoload.php';

// Import the framework application class used to build the container, router, and request pipeline.
use Core\Application;

// Create the application with the project root; Application::boot() registers core services and loads routes.
$app = Application::boot(basePath: dirname(__DIR__));

// Hand the current HTTP request to the framework; this eventually dispatches a route and sends a response.
$app->run();
