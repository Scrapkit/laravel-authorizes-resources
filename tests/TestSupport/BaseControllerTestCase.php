<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Scrapkit\AuthorizesResources\Tests\TestCase;
use Scrapkit\AuthorizesResources\Tests\TestSupport\AltModels\Post as AltPost;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers\ExplicitModelController;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers\OptedOutController;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers\PostController;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers\ReportController;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Models\Post;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\AltPostPolicy;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\PostPolicy;

class BaseControllerTestCase extends TestCase
{
    public function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        config()->set('authorizes-resources.model_namespaces', [
            'Scrapkit\\AuthorizesResources\\Tests\\TestSupport\\Models',
            'Scrapkit\\AuthorizesResources\\Tests\\TestSupport\\AltModels',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(AltPost::class, AltPostPolicy::class);
        PostPolicy::$checks = [];
        AltPostPolicy::$checks = [];
    }

    protected function defineDatabaseMigrations(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
    }

    protected function defineRoutes($router)
    {
        $router->middleware(SubstituteBindings::class)->group(function () use ($router) {
            $router->resource('posts', PostController::class);
            $router->post('posts/{post}/publish', [PostController::class, 'publish']);
            $router->get('explicit', [ExplicitModelController::class, 'index']);
            $router->get('opted-out', [OptedOutController::class, 'index']);
            $router->get('reports', [ReportController::class, 'index']);
        });
    }
}
