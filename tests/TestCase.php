<?php

namespace Scrapkit\AuthorizesResources\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Scrapkit\AuthorizesResources\AuthorizesResourcesServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            AuthorizesResourcesServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
    }
}
