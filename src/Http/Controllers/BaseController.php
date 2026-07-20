<?php

namespace Scrapkit\AuthorizesResources\Http\Controllers;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Authorizes every resource action against the model's Policy, deducing the
 * model from the controller name (UserController -> User), so child
 * controllers don't need to wire authorization themselves.
 *
 * Each method in resourceAbilityMap() is bound to its policy ability through
 * the `can` middleware: class-level abilities (index, create, store) authorize
 * against the model class, instance-level abilities against the route-bound
 * model, resolved by the router before authorization runs.
 */
abstract class BaseController implements HasMiddleware
{
    /**
     * Explicit model class to authorize against. Takes precedence over
     * name-based deduction.
     *
     * @var class-string|null
     */
    protected static ?string $model = null;

    /**
     * Set to false to opt out of automatic resource authorization.
     */
    protected static bool $authorizesResources = true;

    /**
     * Map of controller method => policy ability.
     *
     * Override to register custom abilities (e.g. 'publish' => 'publish').
     *
     * @return array<string, string>
     */
    protected static function resourceAbilityMap(): array
    {
        return [
            'index' => 'viewAny',
            'create' => 'create',
            'store' => 'create',
            'show' => 'view',
            'edit' => 'update',
            'update' => 'update',
            'destroy' => 'delete',
        ];
    }

    /**
     * Controller methods authorized against the model class (no instance).
     *
     * @return list<string>
     */
    protected static function resourceMethodsWithoutModels(): array
    {
        return ['index', 'create', 'store'];
    }

    /**
     * Wire every action to its policy ability through the `can` middleware.
     *
     * @return array<int, Middleware|Closure>
     */
    public static function middleware(): array
    {
        if (! static::$authorizesResources) {
            return [];
        }

        $model = static::$model ?? static::resolveModelClass();

        if ($model === null) {
            return [static::unresolvableModelMiddleware()];
        }

        $parameter = Str::snake(class_basename($model));

        $middleware = [];

        foreach (static::resourceAbilityMap() as $method => $ability) {
            $target = in_array($method, static::resourceMethodsWithoutModels(), true)
                ? $model
                : $parameter;

            $middleware[] = new Middleware("can:{$ability},{$target}", only: [$method]);
        }

        return $middleware;
    }

    /**
     * Deduces the model class from the controller name by stripping the
     * "Controller" suffix and searching the configured namespaces in order.
     *
     * @return class-string|null
     */
    protected static function resolveModelClass(): ?string
    {
        $basename = class_basename(static::class);

        if ($basename === 'Controller' || ! str_ends_with($basename, 'Controller')) {
            return null;
        }

        $model = Str::beforeLast($basename, 'Controller');

        foreach (static::modelNamespaces() as $namespace) {
            $candidate = rtrim($namespace, '\\').'\\'.$model;

            if (class_exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * The namespaces searched, in order, when deducing the model class.
     *
     * @return list<string>
     */
    protected static function modelNamespaces(): array
    {
        return (array) config('authorizes-resources.model_namespaces', ['App\\Models']);
    }

    /**
     * Fail-closed guard for controllers whose model could not be resolved:
     * every action throws until the developer sets $model, overrides
     * resolveModelClass(), or opts out via $authorizesResources. Throwing at
     * request time rather than at registration keeps middleware introspection
     * (e.g. route:list) working.
     */
    protected static function unresolvableModelMiddleware(): Closure
    {
        return function (Request $request, Closure $next): never {
            throw new RuntimeException(sprintf(
                'Unable to deduce the model class for [%s]. Set the protected static $model property, '
                .'override resolveModelClass(), or set $authorizesResources to false to opt out. '
                .'Searched namespaces: [%s].',
                static::class,
                implode(', ', static::modelNamespaces()),
            ));
        };
    }
}
