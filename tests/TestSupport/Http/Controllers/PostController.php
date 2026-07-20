<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\Http\Controllers;

use Illuminate\Http\Response;
use Scrapkit\AuthorizesResources\Http\Controllers\BaseController;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Models\Post;

class PostController extends BaseController
{
    protected static function resourceAbilityMap(): array
    {
        return [
            ...parent::resourceAbilityMap(),
            'publish' => 'publish',
        ];
    }

    public function index(): Response
    {
        return response()->noContent();
    }

    public function create(): Response
    {
        return response()->noContent();
    }

    public function store(): Response
    {
        return response()->noContent();
    }

    public function show(Post $post): Response
    {
        return response()->noContent();
    }

    public function edit(Post $post): Response
    {
        return response()->noContent();
    }

    public function update(Post $post): Response
    {
        return response()->noContent();
    }

    public function destroy(Post $post): Response
    {
        return response()->noContent();
    }

    public function publish(Post $post): Response
    {
        return response()->noContent();
    }
}
