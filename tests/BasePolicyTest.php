<?php

use Illuminate\Support\Facades\Gate;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Models\Post;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\BlogPostPolicy;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\PagePolicy;

it('grants an inherited ability through the conventional permission name', function () {
    Gate::define('page:viewAny', fn ($user): bool => true);

    expect((new PagePolicy)->viewAny(actingUser()))->toBeTrue();
});

it('denies an inherited ability when the permission is not granted', function () {
    Gate::define('page:viewAny', fn ($user): bool => false);

    expect((new PagePolicy)->viewAny(actingUser()))->toBeFalse();
});

it('denies when the permission does not exist at all', function () {
    expect((new PagePolicy)->create(actingUser()))->toBeFalse();
});

it('derives a camelCase model key from multi-word policy names', function () {
    Gate::define('blogPost:create', fn ($user): bool => true);

    expect((new BlogPostPolicy)->create(actingUser()))->toBeTrue();
});

it('checks a distinct permission per ability', function () {
    $checked = [];

    foreach (['page:viewAny', 'page:view', 'page:create', 'page:update', 'page:delete'] as $permission) {
        Gate::define($permission, function ($user) use ($permission, &$checked): bool {
            $checked[] = $permission;

            return true;
        });
    }

    $policy = new PagePolicy;
    $page = new Post;

    $policy->viewAny(actingUser());
    $policy->view(actingUser(), $page);
    $policy->create(actingUser());
    $policy->update(actingUser(), $page);
    $policy->delete(actingUser(), $page);

    expect($checked)->toBe(['page:viewAny', 'page:view', 'page:create', 'page:update', 'page:delete']);
});
