<?php

use Illuminate\Support\Facades\Gate;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Models\Post;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\Inherited\PostPolicy as InheritedPostPolicy;

/**
 * Full chain: BaseController middleware -> policy extending BasePolicy ->
 * conventional permission name resolved through the Gate.
 */
beforeEach(function () {
    Gate::policy(Post::class, InheritedPostPolicy::class);
});

it('authorizes a resource action end to end through the conventional permission', function () {
    Gate::define('post:viewAny', fn ($user): bool => $user->name === 'authorized');

    $this->actingAs(actingUser());

    $this->get('/posts')->assertSuccessful();
});

it('denies a resource action end to end without the permission', function () {
    Gate::define('post:viewAny', fn ($user): bool => $user->name === 'authorized');

    $this->actingAs(actingUser('denied'));

    $this->get('/posts')->assertForbidden();
});

it('authorizes an instance action end to end', function () {
    Gate::define('post:update', fn ($user): bool => $user->name === 'authorized');

    $post = Post::create(['title' => 'Hello']);

    $this->actingAs(actingUser());

    $this->put("/posts/{$post->id}")->assertSuccessful();
});
