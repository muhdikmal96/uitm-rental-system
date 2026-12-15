<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        $connection = $app->make('db')->connection();
        $database = $connection->getDatabaseName();

        $isTestDatabase = match ($connection->getDriverName()) {
            'pgsql' => is_string($database) && preg_match('/_(test|testing)\z/', $database) === 1,
            'sqlite' => $database === ':memory:',
            default => false,
        };

        if (! $app->environment('testing') || ! $isTestDatabase) {
            throw new RuntimeException(
                'Tests require a PostgreSQL database ending in _test or _testing, or in-memory SQLite.'
            );
        }

        return $app;
    }
}
