<?php

namespace Mier48\LaravelAdminTheme\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Mier48\LaravelAdminTheme\LaravelAdminThemeServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelAdminThemeServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);

        // Setup admin theme config
        $app['config']->set('admin-theme.languages', [
            'es' => [
                'name' => 'Español',
                'flag' => 'es',
                'locale' => 'es',
                'default' => true,
            ],
            'en' => [
                'name' => 'English',
                'flag' => 'gb',
                'locale' => 'en',
                'default' => false,
            ],
        ]);
    }
}
