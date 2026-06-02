<?php
declare(strict_types=1);

$root = dirname(__DIR__);

$application = file_get_contents($root . '/core/Application.php');
$dispatcher  = file_get_contents($root . '/core/Http/Dispatcher.php');
$connection  = file_get_contents($root . '/core/Database/Connection.php');
$migrator    = file_get_contents($root . '/core/Database/Migrator.php');

$failures = [];

if ($application === false || preg_match('/\bmatch\s*\(/', $application) !== 1) {
    $failures[] = 'Core\\Application should use a PHP 8 match expression for driver selection.';
}

$promotedConstructors = [
    'Core\\Http\\Dispatcher' => [
        'source' => $dispatcher,
        'patterns' => [
            '/__construct\s*\(/',
            '/private\s+Container\s+\$container/',
        ],
    ],
    'Core\\Database\\Connection' => [
        'source' => $connection,
        'patterns' => [
            '/__construct\s*\(/',
            '/private\s+DatabaseDriver\s+\$driver/',
            '/private\s+array\s+\$config/',
        ],
    ],
    'Core\\Database\\Migrator' => [
        'source' => $migrator,
        'patterns' => [
            '/__construct\s*\(/',
            '/private\s+Connection\s+\$connection/',
            '/private\s+string\s+\$schemaPath/',
        ],
    ],
];

foreach ($promotedConstructors as $class => $check) {
    $usesPromotion = $check['source'] !== false;

    foreach ($check['patterns'] as $pattern) {
        $usesPromotion = $usesPromotion && preg_match($pattern, $check['source']) === 1;
    }

    if (!$usesPromotion) {
        $failures[] = "$class should use constructor property promotion.";
    }
}

if ($failures !== []) {
    fwrite(STDERR, implode(PHP_EOL, $failures) . PHP_EOL);
    exit(1);
}

echo "PHP feature usage test passed." . PHP_EOL;
