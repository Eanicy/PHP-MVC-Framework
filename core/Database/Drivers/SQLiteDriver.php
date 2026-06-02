<?php
declare(strict_types=1);

namespace Core\Database\Drivers;

use Core\Database\DatabaseDriver;
use PDO;

class SQLiteDriver implements DatabaseDriver
{
    // Called by Connection::pdo() when config/database.php selects the sqlite connection.
    public function connect(array $config): PDO
    {
        // Read the SQLite database file path from the selected connection config.
        $databaseFile = $config['database'];

        // Build the SQLite DSN expected by PDO.
        $dsn = 'sqlite:' . $databaseFile;

        // Configure PDO to throw exceptions and return associative arrays.
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        // Open the SQLite database file; username and password are not used for SQLite.
        $pdo = new PDO($dsn, null, null, $options);

        // Enable foreign key enforcement for SQLite connections.
        $pdo->exec('PRAGMA foreign_keys = ON');

        // Return the ready PDO connection to Connection::pdo().
        return $pdo;
    }
}
