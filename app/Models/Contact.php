<?php
declare(strict_types=1);

namespace App\Models;

use App\Repositories\ContactRepositoryInterface;
use Core\Database\Model;

class Contact extends Model implements ContactRepositoryInterface
{
    
    protected string $table = 'contacts';

    

    public function all(): array
    {
        $sql = 'SELECT * FROM contacts ORDER BY name ASC';
        return $this->connection->selectAll($sql);
    }

    

    public function search(string $query): array
    {
        $likePattern = '%' . $query . '%';

        $sql = 'SELECT * FROM contacts
                WHERE name    LIKE ?
                   OR email   LIKE ?
                   OR phone   LIKE ?
                   OR company LIKE ?
                ORDER BY name ASC';

        $bindings = [
            $likePattern,
            $likePattern,
            $likePattern,
            $likePattern,
        ];

        return $this->connection->selectAll($sql, $bindings);
    }

    

    public function totals(): array
    {
        $sql = 'SELECT
                    COUNT(*)                                                              AS total,
                    SUM(CASE WHEN email   IS NOT NULL AND email   <> "" THEN 1 ELSE 0 END) AS with_email,
                    SUM(CASE WHEN phone   IS NOT NULL AND phone   <> "" THEN 1 ELSE 0 END) AS with_phone,
                    SUM(CASE WHEN company IS NOT NULL AND company <> "" THEN 1 ELSE 0 END) AS with_company
                FROM contacts';

        $row = $this->connection->selectOne($sql);

        if ($row === null) {
            return [
                'total'        => 0,
                'with_email'   => 0,
                'with_phone'   => 0,
                'with_company' => 0,
            ];
        }

        return [
            'total'        => (int) $row['total'],
            'with_email'   => (int) $row['with_email'],
            'with_phone'   => (int) $row['with_phone'],
            'with_company' => (int) $row['with_company'],
        ];
    }
}
