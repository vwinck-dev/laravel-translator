<?php

declare(strict_types=1);

namespace LaravelTranslator\Tests;

use LaravelTranslator\Providers\TranslationServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    /**
     * Get package providers.
     *
     * @param mixed $app
     * @return string[]
     */
    protected function getPackageProviders($app): array
    {
        return [TranslationServiceProvider::class];
    }

    /**
     * Define environment setup.
     *
     * @param mixed $app
     * @return void
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');

        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}
