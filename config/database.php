<?php
declare(strict_types=1);

// Database settings are loaded in Application::registerCoreBindings() to create the PDO connection.
return [
    // Selects which connection block the framework uses; change to 'mysql' to use the MySQL settings below.
    'default' => 'sqlite',
    // Each named connection contains the values needed by the matching DatabaseDriver implementation.
    'connections' => [
        // MySQLDriver reads these values when DatabaseDriver::connect() is called.
        'mysql' => [
            'host'     => '127.0.0.1',
            'port'     => 3306,
            'database' => 'mvc_contacts',
            'username' => 'root',
            'password' => '',
            'charset'  => 'utf8mb4',
        ],
        // SQLiteDriver reads this path and opens the local database file.
        'sqlite' => [
            'database' => __DIR__ . '/../database/contacts.sqlite',
        ],
    ],
];
