<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        // Una configuración cacheada puede ignorar el entorno aislado de PHPUnit.
        if ($app->configurationIsCached()) {
            throw new \RuntimeException('Las pruebas requieren una configuración sin caché.');
        }

        $app->make(Kernel::class)->bootstrap();

        // Abortamos antes de que RefreshDatabase ejecute cualquier migración.
        if (
            ! $app->environment('testing')
            || $app['config']->get('database.default') !== 'sqlite'
            || $app['config']->get('database.connections.sqlite.database') !== ':memory:'
            || $app['config']->get('database.connections.sqlite.url')
        ) {
            throw new \RuntimeException('Las pruebas requieren SQLite en memoria y sin URL externa.');
        }

        return $app;
    }
}
