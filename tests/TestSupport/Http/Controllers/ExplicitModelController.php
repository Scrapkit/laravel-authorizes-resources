<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers;

use Illuminate\Http\Response;
use Scrapkit\AuthorizesResources\Http\Controllers\BaseController;
use Scrapkit\AuthorizesResources\Tests\TestSupport\AltModels\Post;

/**
 * Controller whose name would deduce Models\Post, but whose explicit
 * $model points at AltModels\Post instead.
 */
class ExplicitModelController extends BaseController
{
    protected static ?string $model = Post::class;

    public function index(): Response
    {
        return response()->noContent();
    }
}
