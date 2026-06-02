<?php
declare(strict_types=1);

// Migrator::ensureMigrated() loads this file to create and seed the contacts table on first run.
return [
    // The table name checked by Migrator::tableExists() before creating anything.
    'table' => 'contacts',

    // Driver-specific CREATE TABLE statements, selected by the active PDO driver name.
    'create' => [
        // Used when config/database.php sets the default connection to mysql.
        'mysql' => "CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NULL,
            phone VARCHAR(40) NULL,
            company VARCHAR(120) NULL,
            notes TEXT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        // Used when config/database.php sets the default connection to sqlite.
        'sqlite' => "CREATE TABLE IF NOT EXISTS contacts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NULL,
            phone TEXT NULL,
            company TEXT NULL,
            notes TEXT NULL,
            created_at TEXT NOT NULL,
            updated_at TEXT NOT NULL
        )",
    ],

    // Initial rows inserted by Migrator::seed() when the table does not already exist.
    'seed' => [
        ['Test 1',      'test1@analytic.engine',  '+44 20 7946 0958', 'Location test1',     'thing.'],
        ['Test 2',      'test2.hopper@navy.mil','+1 202 555 0143',  'Location test2',                  'Explorer.'],
        ['Test 3',    'test3@kernel.org',     null,               'Location test3',         'Direct.'],
        ['Test 4', 'test4@apollo.org',  '+1 617 555 0177',  'Location test4', 'Wrote the book.'],
        ['Test 5',   'test5@w3.org',           null,               'Location test5',                       'Email is fastest.'],
    ],
];
