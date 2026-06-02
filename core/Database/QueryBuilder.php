<?php
declare(strict_types=1);

namespace Core\Database;

class QueryBuilder
{
    // Connection used to execute SQL built by this builder.
    private Connection $connection;
    // Table name this builder targets, supplied by Model::query().
    private string $table;

    // WHERE fragments accumulated by where().
    private array $wheres;

    // Bound values for WHERE placeholders, kept separate from SQL for safety.
    private array $bindings;

    // ORDER BY fragment selected by orderBy(), or null when unordered.
    private ?string $orderBy;
    // LIMIT value used by first(), or null for no limit.
    private ?int $limit;

    public function __construct(Connection $connection, string $table)
    {
        // Store the connection provided by the model.
        $this->connection = $connection;
        // Store the table name used in generated SQL.
        $this->table      = $table;
        // Start with no WHERE conditions.
        $this->wheres     = [];
        // Start with no bound values.
        $this->bindings   = [];
        // Start with no ORDER BY clause.
        $this->orderBy    = null;
        // Start with no LIMIT clause.
        $this->limit      = null;
    }

    // Adds a WHERE condition; Model::find/update/delete call this for primary-key filtering.
    public function where(string $column, string $operator, mixed $value): self
    {
        // Add a SQL fragment with a placeholder to keep values bound safely.
        $this->wheres[]   = "$column $operator ?";
        // Store the value that will fill the placeholder when the query runs.
        $this->bindings[] = $value;
        // Return this builder so calls can be chained.
        return $this;
    }

    // Adds ORDER BY for SELECT queries; Model::all() uses this by default.
    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        // Normalize direction so only ASC or DESC are allowed into SQL.
        $upper = strtoupper($direction);
        // Use DESC only when explicitly requested.
        if ($upper === 'DESC') {
            $this->orderBy = "$column DESC";
        } else {
            // Default any other value to ASC to avoid unsafe direction text.
            $this->orderBy = "$column ASC";
        }
        // Return this builder so calls can be chained.
        return $this;
    }

    // Executes a SELECT query and returns all rows.
    public function get(): array
    {
        // Start with SELECT * FROM table plus any WHERE clause.
        $sql = "SELECT * FROM {$this->table}" . $this->buildWhereClause();

        // Append ORDER BY when orderBy() was called.
        if ($this->orderBy !== null) {
            $sql .= " ORDER BY {$this->orderBy}";
        }
        // Append LIMIT when first() requested only one row.
        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
        }

        // Execute the SELECT with accumulated bindings and return all rows.
        return $this->connection->selectAll($sql, $this->bindings);
    }

    // Executes a SELECT query and returns the first row or null.
    public function first(): ?array
    {
        // Limit the next get() call to one row.
        $this->limit = 1;

        // Execute the SELECT.
        $rows = $this->get();
        // No rows means the lookup did not find a record.
        if (count($rows) === 0) {
            return null;
        }
        // Return the first row from the result set.
        return $rows[0];
    }

    // Builds and runs an INSERT statement; Model::create() calls this.
    public function insert(array $data): string
    {
        // Column names come from the keys of the payload.
        $columns      = array_keys($data);
        // Values are bound separately to the prepared statement.
        $values       = array_values($data);
        // Create one ? placeholder for each column.
        $placeholders = array_fill(0, count($columns), '?');

        // Build the INSERT statement from columns and placeholders.
        $sql = "INSERT INTO {$this->table} ("
             . implode(', ', $columns)
             . ") VALUES ("
             . implode(', ', $placeholders)
             . ")";

        // Run the prepared INSERT.
        $this->connection->run($sql, $values);
        // Return the database-generated id to the caller.
        return $this->connection->lastInsertId();
    }

    // Builds and runs an UPDATE statement; Model::update() calls this after where().
    public function update(array $data): int
    {
        // Build "column = ?" fragments for each payload key.
        $assignments = [];
        // Each assignment value is bound later in the same order.
        foreach (array_keys($data) as $column) {
            $assignments[] = "$column = ?";
        }

        // Build UPDATE table SET col = ?, ... plus the accumulated WHERE clause.
        $sql = "UPDATE {$this->table} SET "
             . implode(', ', $assignments)
             . $this->buildWhereClause();

        // UPDATE bindings must place new values before WHERE values because the SQL placeholders appear that way.
        $allBindings = array_merge(array_values($data), $this->bindings);

        // Execute the prepared UPDATE and return affected-row count.
        $statement = $this->connection->run($sql, $allBindings);
        return $statement->rowCount();
    }

    // Builds and runs a DELETE statement; Model::delete() calls this after where().
    public function delete(): int
    {
        // Build DELETE FROM table plus the accumulated WHERE clause.
        $sql = "DELETE FROM {$this->table}" . $this->buildWhereClause();

        // Execute the prepared DELETE and return affected-row count.
        $statement = $this->connection->run($sql, $this->bindings);
        return $statement->rowCount();
    }

    // Converts accumulated where() calls into a SQL WHERE clause.
    private function buildWhereClause(): string
    {
        // No conditions means the query should not include WHERE.
        if (count($this->wheres) === 0) {
            return '';
        }
        // Join multiple conditions with AND and prefix them with WHERE.
        return ' WHERE ' . implode(' AND ', $this->wheres);
    }
}
