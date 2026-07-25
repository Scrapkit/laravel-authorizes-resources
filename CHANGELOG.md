# Changelog

All notable changes to `laravel-authorizes-resources` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-07-25

First stable release. No code changes from 0.1.0: the public API has been
reviewed and is now frozen. From here on any breaking change requires a MAJOR,
and anything removed is deprecated in a MINOR first.

## [0.1.0] - 2026-07-20

Initial release. Convention-based resource authorization for Laravel controllers.

### Added

- `BaseController`, which implements `HasMiddleware` and wires `authorizeResource`
  automatically by deducing the model class from the controller name
  (`UserController` → `User`), so resource controllers need no per-action
  authorization boilerplate.
- `BasePolicy`, an abstract policy mapping the standard resource abilities
  (`viewAny`, `view`, `create`, `update`, `delete`) onto permission names derived
  from the model key.
- Config file `authorizes-resources.php` with `model_namespaces`: the namespaces
  searched in order when resolving a controller's model class, first match wins.
