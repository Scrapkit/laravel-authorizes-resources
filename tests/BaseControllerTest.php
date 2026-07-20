<?php

use Scrapkit\AuthorizesResources\Tests\TestSupport\Models\Post;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\PostPolicy;

dataset('resource abilities', [
    'index' => ['get', '/posts', 'viewAny'],
    'create' => ['get', '/posts/create', 'create'],
    'store' => ['post', '/posts', 'create'],
    'show' => ['get', '/posts/{post}', 'view'],
    'edit' => ['get', '/posts/{post}/edit', 'update'],
    'update' => ['put', '/posts/{post}', 'update'],
    'destroy' => ['delete', '/posts/{post}', 'delete'],
]);

it('authorizes the mapped ability and lets a granted user through', function (string $method, string $uri, string $ability) {
    $post = Post::create(['title' => 'Hello']);
    $uri = str_replace('{post}', (string) $post->id, $uri);

    $this->actingAs(actingUser());

    $this->{$method}($uri)->assertSuccessful();

    expect(PostPolicy::$checks)->toHaveCount(1)
        ->and(PostPolicy::$checks[0][0])->toBe($ability);
})->with('resource abilities');

it('denies a user the policy rejects', function (string $method, string $uri, string $ability) {
    $post = Post::create(['title' => 'Hello']);
    $uri = str_replace('{post}', (string) $post->id, $uri);

    $this->actingAs(actingUser('denied'));

    $this->{$method}($uri)->assertForbidden();

    expect(PostPolicy::$checks)->toHaveCount(1)
        ->and(PostPolicy::$checks[0][0])->toBe($ability);
})->with('resource abilities');

it('passes the route-bound model to the policy', function () {
    $post = Post::create(['title' => 'Hello']);

    $this->actingAs(actingUser());

    $this->put("/posts/{$post->id}")->assertSuccessful();

    expect(PostPolicy::$checks[0][1])->toBeInstanceOf(Post::class)
        ->and(PostPolicy::$checks[0][1]->is($post))->toBeTrue();
});

it('authorizes custom abilities added to the resource ability map', function () {
    $post = Post::create(['title' => 'Hello']);

    $this->actingAs(actingUser());
    $this->post("/posts/{$post->id}/publish")->assertSuccessful();

    expect(PostPolicy::$checks)->toHaveCount(1)
        ->and(PostPolicy::$checks[0][0])->toBe('publish')
        ->and(PostPolicy::$checks[0][1]->is($post))->toBeTrue();
});

it('denies custom abilities the policy rejects', function () {
    $post = Post::create(['title' => 'Hello']);

    $this->actingAs(actingUser('denied'));
    $this->post("/posts/{$post->id}/publish")->assertForbidden();
});

it('rejects guests on authorized actions', function () {
    $this->get('/posts')->assertForbidden();

    expect(PostPolicy::$checks)->toBeEmpty();
});
