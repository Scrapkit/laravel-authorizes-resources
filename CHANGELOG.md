# Changelog

All notable changes to `laravel-authorizes-resources` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## v0.1.0 - 2026-07-25

Release iniziale. Autorizzazione delle risorse convention-based per i controller Laravel.

- `BaseController`: aggancia `authorizeResource` deducendo il model dal nome del controller (`UserController` → `User`).
- `BasePolicy`: mappa le ability standard (`viewAny`, `view`, `create`, `update`, `delete`) sui permessi derivati dalla chiave del model.
- Config `authorizes-resources.php` con `model_namespaces`.

Vedi [CHANGELOG.md](https://github.com/Scrapkit/laravel-authorizes-resources/blob/main/CHANGELOG.md).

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
