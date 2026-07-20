<?php

namespace Scrapkit\AuthorizesResources\Tests\TestSupport\Policies;

use Scrapkit\AuthorizesResources\Tests\TestSupport\User;

/**
 * Recording policy for AltModels\Post, so tests can tell which model
 * class an authorization check was routed to.
 */
class AltPostPolicy
{
    /** @var array<int, string> */
    public static array $checks = [];

    public function viewAny(User $user): bool
    {
        static::$checks[] = 'viewAny';

        return $user->name === 'authorized';
    }
}
