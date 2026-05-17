<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Core\Application;
use Core\Database\Migrator;

$app      = Application::boot(basePath: dirname(__DIR__));
$migrator = $app->container->resolve(Migrator::class);

$result = $migrator->runFresh();

echo "Migrated {$result['table']} table on driver: {$result['driver']}\n";

if ($result['seeded'] > 0) {
    echo "Seeded {$result['seeded']} sample rows.\n";
} else {
    echo "Table already populated; no seed inserted.\n";
}
