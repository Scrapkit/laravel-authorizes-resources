<?php

namespace Scrapkit\AuthorizesResources\Policies;

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Maps every standard resource ability to a permission named by convention:
 * "{modelCamelCase}:{ability}" (e.g. "user:viewAny"), where the model key is
 * derived from the policy class name (UserPolicy => "user").
 *
 * Concrete policies inherit the purely permission-based abilities and override
 * only those needing extra logic. The permission strings resolve through
 * $user->can(), so any Gate-registered ability source works — including
 * spatie/laravel-permission's permission names.
 */
abstract class BasePolicy
{
    /**
     * Permission name for the given ability (e.g. "user:viewAny").
     */
    protected function permission(string $ability): string
    {
        return $this->modelKey().':'.$ability;
    }

    /**
     * Model key derived from the policy name (UserPolicy => "user").
     */
    protected function modelKey(): string
    {
        return Str::camel(Str::beforeLast(class_basename(static::class), 'Policy'));
    }

    public function viewAny(Authorizable $user): bool
    {
        return $user->can($this->permission('viewAny'));
    }

    public function view(Authorizable $user, Model $model): bool
    {
        return $user->can($this->permission('view'));
    }

    public function create(Authorizable $user): bool
    {
        return $user->can($this->permission('create'));
    }

    public function update(Authorizable $user, Model $model): bool
    {
        return $user->can($this->permission('update'));
    }

    public function delete(Authorizable $user, Model $model): bool
    {
        return $user->can($this->permission('delete'));
    }
}
