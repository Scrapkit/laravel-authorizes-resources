<?php

namespace Scrapkit\AuthorizesResources;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class AuthorizesResourcesServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('laravel-authorizes-resources')
            ->hasConfigFile();
    }
}
