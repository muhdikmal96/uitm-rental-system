<?php

namespace Tests\Unit;

use App\Database\PostgresConnection;
use Illuminate\Database\Connection;
use PDO;
use PDOStatement;
use Tests\TestCase;

class PostgresBooleanBindingTest extends TestCase
{
    public function test_pgsql_prepare_and_bind_pipeline_preserves_booleans_as_literal_strings(): void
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

        $prepared = $connection->prepareBindings([false, true, 0, 1, 'hello']);

        $this->assertSame(['false', 'true', 0, 1, 'hello'], $prepared);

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

        $connection->bindValues($statement, $prepared);

        $this->assertSame([
            [1, 'false', PDO::PARAM_STR],
            [2, 'true', PDO::PARAM_STR],
            [3, 0, PDO::PARAM_INT],
            [4, 1, PDO::PARAM_INT],
            [5, 'hello', PDO::PARAM_STR],
        ], $bound);
    }
}
