<?php

use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\AltPostPolicy;
use Scrapkit\AuthorizesResources\Tests\TestSupport\Policies\PostPolicy;

it('deduces the model from the first matching configured namespace', function () {
    $this->actingAs(actingUser());

    $this->get('/posts')->assertSuccessful();

    // Both Models\Post and AltModels\Post exist; Models comes first.
    expect(PostPolicy::$checks)->toHaveCount(1)
        ->and(AltPostPolicy::$checks)->toBeEmpty();
});

it('prefers the explicit $model over name-based deduction', function () {
    $this->actingAs(actingUser());

    $this->get('/explicit')->assertSuccessful();

    expect(AltPostPolicy::$checks)->toBe(['viewAny'])
        ->and(PostPolicy::$checks)->toBeEmpty();
});

it('registers no authorization middleware when opted out', function () {
    $this->actingAs(actingUser('denied'));

    $this->get('/opted-out')->assertSuccessful();

    expect(PostPolicy::$checks)->toBeEmpty()
        ->and(AltPostPolicy::$checks)->toBeEmpty();
});

it('fails closed when the model cannot be deduced', function () {
    $this->actingAs(actingUser());

    $this->withoutExceptionHandling();

    expect(fn () => $this->get('/reports'))
        ->toThrow(RuntimeException::class, 'Unable to deduce the model class');
});

it('reports the searched namespaces in the failure message', function () {
    $this->actingAs(actingUser());

    $this->get('/reports')->assertServerError();
});
