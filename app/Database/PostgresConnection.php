<?php

namespace App\Database;

use DateTimeInterface;
use Illuminate\Database\PostgresConnection as BasePostgresConnection;
use PDO;

class PostgresConnection extends BasePostgresConnection
{
    /**
     * Prepare the query bindings for execution.
     *
     * Laravel's base Connection::prepareBindings() casts PHP booleans to
     * integers (0/1). Under PDO::ATTR_EMULATE_PREPARES => true on pdo_pgsql,
     * integer bindings are emitted unquoted (e.g. WHERE is_read = 0),
     * triggering SQLSTATE[42883]/SQLSTATE[42804] in PostgreSQL.
     */
    public function prepareBindings(array $bindings): array
    {
        $grammar = $this->getQueryGrammar();

        foreach ($bindings as $key => $value) {
            if ($value instanceof DateTimeInterface) {
                $bindings[$key] = $value->format($grammar->getDateFormat());
            } elseif (is_bool($value)) {
                $bindings[$key] = $value ? 'true' : 'false';
            }
        }

        return $bindings;
    }

    /**
     * Bind values to their parameters in the given statement.
     *
     * Guards raw boolean bindings that bypass prepareBindings().
     */
    public function bindValues($statement, $bindings): void
    {
        foreach ($bindings as $key => $value) {
            $boundValue = is_bool($value) ? ($value ? 'true' : 'false') : $value;

            $statement->bindValue(
                is_string($key) ? $key : $key + 1,
                $boundValue,
                match (true) {
                    is_int($value) => PDO::PARAM_INT,
                    is_resource($value) => PDO::PARAM_LOB,
                    default => PDO::PARAM_STR,
                },
            );
        }
    }
}
