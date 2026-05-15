<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Core\Application;

$app = Application::boot(basePath: dirname(__DIR__));
$app->run();
