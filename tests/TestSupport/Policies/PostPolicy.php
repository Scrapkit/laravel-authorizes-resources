<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\Policies;

use Illuminate\Database\Eloquent\Model;
use Scrapkit\AuthorizesResources\Tests\TestSupport\User;

/**
 * Records every ability check so tests can assert which ability was
 * invoked and which model instance reached the policy. Grants access
 * only to users named "authorized".
 */
class PostPolicy
{
    /** @var array<int, array{string, Model|null}> */
    public static array $checks = [];

    public function viewAny(User $user): bool
    {
        static::$checks[] = ['viewAny', null];

        return $this->grants($user);
    }

    public function view(User $user, Model $post): bool
    {
        static::$checks[] = ['view', $post];

        return $this->grants($user);
    }

    public function create(User $user): bool
    {
        static::$checks[] = ['create', null];

        return $this->grants($user);
    }

    public function update(User $user, Model $post): bool
    {
        static::$checks[] = ['update', $post];

        return $this->grants($user);
    }

    public function delete(User $user, Model $post): bool
    {
        static::$checks[] = ['delete', $post];

        return $this->grants($user);
    }

    public function publish(User $user, Model $post): bool
    {
        static::$checks[] = ['publish', $post];

        return $this->grants($user);
    }

    protected function grants(User $user): bool
    {
        return $user->name === 'authorized';
    }
}
