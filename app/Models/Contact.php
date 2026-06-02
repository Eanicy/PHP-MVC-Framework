<?php
declare(strict_types=1);

namespace App\Models;

use App\Repositories\ContactRepositoryInterface;
use Core\Database\Model;

class Contact extends Model implements ContactRepositoryInterface
{
    // Table used by inherited Model CRUD methods and QueryBuilder.
    protected string $table = 'contacts';

    // Overrides Model::all(); ContactController::index() calls this for the unfiltered list.
    public function all(): array
    {
        // Keep contact lists alphabetical instead of the Model default primary-key order.
        $sql = 'SELECT * FROM contacts ORDER BY name ASC';
        // Run the query through the shared Connection and return all rows.
        return $this->connection->selectAll($sql);
    }

    // Called by ContactController::index() when the user submits the search form.
    public function search(string $query): array
    {
        // Wrap the query in SQL wildcards so LIKE can match text anywhere in each field.
        $likePattern = '%' . $query . '%';

        // Search the visible contact fields and keep results sorted by name.
        $sql = 'SELECT * FROM contacts
                WHERE name    LIKE ?
                   OR email   LIKE ?
                   OR phone   LIKE ?
                   OR company LIKE ?
                ORDER BY name ASC';

        // Bind the same search pattern to each LIKE placeholder to avoid SQL injection.
        $bindings = [
            $likePattern,
            $likePattern,
            $likePattern,
            $likePattern,
        ];

        // Execute the prepared SELECT and return matching rows.
        return $this->connection->selectAll($sql, $bindings);
    }

    // Called by HomeController::index() to display summary cards on the home page.
    public function totals(): array
    {
        // Aggregate total contacts and counts of rows with non-empty optional fields.
        $sql = 'SELECT
                    COUNT(*)                                                              AS total,
                    SUM(CASE WHEN email   IS NOT NULL AND email   <> "" THEN 1 ELSE 0 END) AS with_email,
                    SUM(CASE WHEN phone   IS NOT NULL AND phone   <> "" THEN 1 ELSE 0 END) AS with_phone,
                    SUM(CASE WHEN company IS NOT NULL AND company <> "" THEN 1 ELSE 0 END) AS with_company
                FROM contacts';

        // Fetch the single aggregate row.
        $row = $this->connection->selectOne($sql);

        // If the database returns no row, provide zeros so the view can still render safely.
        if ($row === null) {
            return [
                'total'        => 0,
                'with_email'   => 0,
                'with_phone'   => 0,
                'with_company' => 0,
            ];
        }

        // Cast aggregate values to integers because PDO may return numeric SQL values as strings.
        return [
            'total'        => (int) $row['total'],
            'with_email'   => (int) $row['with_email'],
            'with_phone'   => (int) $row['with_phone'],
            'with_company' => (int) $row['with_company'],
        ];
    }
}
