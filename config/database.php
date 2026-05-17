<?php
declare(strict_types=1);

return [
    'default' => 'sqlite',
    'connections' => [
        'mysql' => [
            'host'     => '127.0.0.1',
            'port'     => 3306,
            'database' => 'mvc_contacts',
            'username' => 'root',
            'password' => '',
            'charset'  => 'utf8mb4',
        ],
        'sqlite' => [
            'database' => __DIR__ . '/../database/contacts.sqlite',
        ],
    ],
];
