<?php
declare(strict_types=1);

namespace Core\Database\Drivers;

use Core\Database\DatabaseDriver;
use PDO;

class SQLiteDriver implements DatabaseDriver
{
    public function connect(array $config): PDO
    {
        $databaseFile = $config['database'];

        $dsn = 'sqlite:' . $databaseFile;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        $pdo = new PDO($dsn, null, null, $options);

        
        $pdo->exec('PRAGMA foreign_keys = ON');

        return $pdo;
    }
}
