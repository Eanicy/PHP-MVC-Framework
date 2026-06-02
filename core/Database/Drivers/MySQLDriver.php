<?php
declare(strict_types=1);

namespace Core\Database\Drivers;

use Core\Database\DatabaseDriver;
use PDO;

class MySQLDriver implements DatabaseDriver
{
    // Called by Connection::pdo() when config/database.php selects the mysql connection.
    public function connect(array $config): PDO
    {
        // Read host from the selected MySQL connection config.
        $host     = $config['host'];
        // Use configured port or default to the standard MySQL port.
        $port     = isset($config['port'])    ? (int) $config['port']    : 3306;
        // Read the database/schema name.
        $database = $config['database'];
        // Use configured charset or default to utf8mb4 for broad Unicode support.
        $charset  = isset($config['charset']) ? $config['charset']       : 'utf8mb4';
        // Read username when provided.
        $username = isset($config['username']) ? $config['username']     : null;
        // Read password when provided.
        $password = isset($config['password']) ? $config['password']     : null;

        // Build the MySQL DSN string PDO expects.
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $host,
            $port,
            $database,
            $charset
        );

        // Configure PDO for exceptions, associative rows, and real prepared statements.
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Open and return the PDO connection to Connection::pdo().
        return new PDO($dsn, $username, $password, $options);
    }
}
