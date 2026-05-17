<?php
declare(strict_types=1);

namespace Core\Database\Drivers;

use Core\Database\DatabaseDriver;
use PDO;

class MySQLDriver implements DatabaseDriver
{
    public function connect(array $config): PDO
    {
        $host     = $config['host'];
        $port     = isset($config['port'])    ? (int) $config['port']    : 3306;
        $database = $config['database'];
        $charset  = isset($config['charset']) ? $config['charset']       : 'utf8mb4';
        $username = isset($config['username']) ? $config['username']     : null;
        $password = isset($config['password']) ? $config['password']     : null;

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $host,
            $port,
            $database,
            $charset
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        return new PDO($dsn, $username, $password, $options);
    }
}
