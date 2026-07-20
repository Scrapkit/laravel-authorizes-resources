# Convention-based automatic authorization for Laravel resource controllers and policies

[![Latest Version on Packagist](https://img.shields.io/packagist/v/scrapkit/laravel-authorizes-resources.svg?style=flat-square)](https://packagist.org/packages/scrapkit/laravel-authorizes-resources)
[![GitHub Tests Action Status](https://github.com/Scrapkit/laravel-authorizes-resources/actions/workflows/run-tests.yml/badge.svg)](https://github.com/Scrapkit/laravel-authorizes-resources/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://github.com/Scrapkit/laravel-authorizes-resources/actions/workflows/fix-php-code-style-issues.yml/badge.svg)](https://github.com/Scrapkit/laravel-authorizes-resources/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/scrapkit/laravel-authorizes-resources.svg?style=flat-square)](https://packagist.org/packages/scrapkit/laravel-authorizes-resources)

Wires every resource controller action to its policy ability, and every policy ability to a conventionally named permission — so a new CRUD needs **zero authorization code**.

- **`BaseController`**: deduces the model from the controller name (`UserController` → `App\Models\User`) and binds each action to the matching policy ability through the `can` middleware (`index` → `viewAny`, `store` → `create`, `update` → `update`, `destroy` → `delete`, …). Fail-closed: a controller whose model cannot be deduced throws at request time unless it explicitly opts out.
- **`BasePolicy`**: resolves each ability to a permission named `{modelCamelCase}:{ability}` (e.g. `user:viewAny`), derived from the policy class name. Works with any Gate-registered ability source — including [spatie/laravel-permission](https://github.com/spatie/laravel-permission) permission names.

```php
class PostController extends BaseController {} // index() is authorized as viewAny on Post

class PostPolicy extends BasePolicy {}         // viewAny checks the "post:viewAny" permission
```

## Installation

Install the package via composer:

```bash
composer require scrapkit/laravel-authorizes-resources
```

Optionally publish the config file:

```bash
php artisan vendor:publish --tag="laravel-authorizes-resources-config"
```

This is the contents of the published config file:

```php
return [
    // The namespaces searched, in order, when deducing a controller's model
    // class from its name (UserController => User).
    'model_namespaces' => ['App\\Models'],
];
```

## Usage

### Controllers

Make your base controller extend the package's `BaseController` and register the policy for each model — nothing else:

```php
use Scrapkit\AuthorizesResources\Http\Controllers\BaseController;

abstract class Controller extends BaseController {}

class UserController extends Controller
{
    // index/create/store/show/edit/update/destroy are authorized
    // automatically against UserPolicy.
}
```

Every action in the ability map is wired to the `can` middleware: class-level abilities (`index`, `create`, `store`) authorize against the model class, instance-level abilities against the route-bound model.

#### Custom abilities

Add custom actions to the map; the ability is checked against the policy method with the same name:

```php
class UserController extends Controller
{
    protected static function resourceAbilityMap(): array
    {
        return [
            ...parent::resourceAbilityMap(),
            'suspend' => 'suspend',
        ];
    }

    public function suspend(User $user) { /* ... */ }
}
```

#### Controllers without a model

Deduction failing is a hard error at request time (fail-closed), so an unauthorized controller can never slip through silently. Controllers that genuinely have no model opt out explicitly:

```php
class ProfileController extends Controller
{
    protected static bool $authorizesResources = false;
}
```

Or point the deduction at the right model when the name doesn't match:

```php
class AccountController extends Controller
{
    protected static ?string $model = User::class;
}
```

### Policies

Extend `BasePolicy` and the standard abilities (`viewAny`, `view`, `create`, `update`, `delete`) are resolved through conventionally named permissions:

```php
use Scrapkit\AuthorizesResources\Policies\BasePolicy;

class UserPolicy extends BasePolicy {} // user:viewAny, user:view, user:create, ...
```

Override only the abilities needing extra logic. Note that PHP parameter contravariance requires keeping the parent's parameter types; narrow them for static analysis with PHPDoc:

```php
class UserPolicy extends BasePolicy
{
    /**
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     */
    public function update(Authorizable $user, Model $model): bool
    {
        return parent::update($user, $model) && $user->canManage($model);
    }
}
```

Permissions are plain Gate abilities: any `Gate::define('user:viewAny', ...)` works, and with [spatie/laravel-permission](https://github.com/spatie/laravel-permission) the names resolve to stored permissions automatically.

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Credits

- [Vincenzo Scozzari](https://github.com/Scoz9)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
