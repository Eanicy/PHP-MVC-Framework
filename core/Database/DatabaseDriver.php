<?php
declare(strict_types=1);

namespace Core\Database;

use PDO;

interface DatabaseDriver
{
    // Connection::pdo() calls this to create a configured PDO instance for the selected driver.
    public function connect(array $config): PDO;
}
