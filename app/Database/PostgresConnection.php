<?php

namespace App\Database;

use Illuminate\Database\PostgresConnection as BasePostgresConnection;
use PDO;

class PostgresConnection extends BasePostgresConnection
{
    /**
     * Bind values to their parameters in the given statement.
     *
     * When PDO::ATTR_EMULATE_PREPARES is enabled on pdo_pgsql (PHP 8.3+),
     * binding PHP boolean false with PDO::PARAM_STR coerces it to "" and
     * triggers SQLSTATE[22P02] on PostgreSQL boolean columns.
     */
    public function bindValues($statement, $bindings): void
    {
        $emulatePrepares = (bool) ($this->getConfig('options')[PDO::ATTR_EMULATE_PREPARES] ?? false);

        foreach ($bindings as $key => $value) {
            $boundValue = ($emulatePrepares && is_bool($value))
                ? ($value ? 'true' : 'false')
                : $value;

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
