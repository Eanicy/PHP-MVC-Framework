<?php
declare(strict_types=1);

namespace Core\Database\Drivers;

use Core\Database\DatabaseDriver;
use PDO;

final class SQLiteDriver implements DatabaseDriver
{
    public function connect(array $config): PDO
    {
        $pdo = new PDO('sqlite:' . $config['database'], null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');
        return $pdo;
    }
}
