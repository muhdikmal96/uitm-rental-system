<?php

namespace Tests\Unit;

use App\Database\PostgresConnection;
use Illuminate\Database\Connection;
use PDO;
use PDOStatement;
use Tests\TestCase;

class PostgresBooleanBindingTest extends TestCase
{
    public function test_pgsql_resolver_binds_booleans_as_literal_strings_when_emulate_prepares_is_enabled(): void
    {
        $resolver = Connection::getResolver('pgsql');
        $this->assertNotNull($resolver);

        $pdo = new PDO('sqlite::memory:');
        $connection = $resolver($pdo, 'uitm_rental_db', '', [
            'driver' => 'pgsql',
            'options' => [
                PDO::ATTR_EMULATE_PREPARES => true,
            ],
        ]);

        $this->assertInstanceOf(PostgresConnection::class, $connection);

        $bound = [];
        $statement = new class($bound) extends PDOStatement {
            public array $captured;

            public function __construct(array &$captured)
            {
                $this->captured = &$captured;
            }

            public function bindValue(string|int $param, mixed $value, int $type = PDO::PARAM_STR): bool
            {
                $this->captured[] = [$param, $value, $type];
                return true;
            }
        };

        $connection->bindValues($statement, [false, true, 42, 'hello']);

        $this->assertSame([
            [1, 'false', PDO::PARAM_STR],
            [2, 'true', PDO::PARAM_STR],
            [3, 42, PDO::PARAM_INT],
            [4, 'hello', PDO::PARAM_STR],
        ], $bound);
    }
}
