<?php

namespace Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use StatamicBoost\StatamicBoostServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            StatamicBoostServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('statamic-boost.docs_path', __DIR__.'/fixtures/docs');
    }

    protected function fixturesPath(string $path = ''): string
    {
        return __DIR__.'/fixtures/docs'.($path ? '/'.$path : '');
    }
}
