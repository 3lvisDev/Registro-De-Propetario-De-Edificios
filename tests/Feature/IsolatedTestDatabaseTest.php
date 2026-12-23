<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IsolatedTestDatabaseTest extends TestCase
{
    public function test_database_is_ephemeral_sqlite(): void
    {
        // Verifica la conexión efectiva, no solo las variables de entorno.
        $connection = DB::connection();

        $this->assertSame('sqlite', $connection->getDriverName());
        $this->assertSame(':memory:', $connection->getDatabaseName());
        $this->assertSame([], array_filter(
            $connection->select('PRAGMA database_list'),
            fn ($database) => $database->file !== ''
        ));
    }
}
