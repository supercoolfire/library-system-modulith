# Core Module Documentation

## Overview
Module 0 (Core) is the foundation of the modular monolith. It handles module discovery, dependency resolution, authentication configuration, and common utilities.

## Installation
1.  **Composer Check**: Ensure Composer is installed.
2.  **Install Dependencies**: `composer install`
3.  **Environment Setup**: Copy `.env.example` to `.env` and configure database and `AUTH_ENABLED`.
4.  **Key Generation**: `php artisan key:generate`
5.  **Migrations**: `php artisan migrate`

## Configuration
-   `AUTH_ENABLED`: Set to `true` or `false` in `.env` to toggle authentication enforcement. Default is `false` unless explicitly set.
-   `core.php`: Configuration file located at `app/Modules/Core/Config/core.php`.

## Architecture
-   **ModuleManager**: Discovers modules in `app/Modules/*` and manages their lifecycle.
-   **OptionalAuth**: Middleware that enforces authentication if `AUTH_ENABLED` is true.
-   **CoreTestCase**: Base test case for all module tests.
    -   Provides helpers: `withAuth()` and `withoutAuth()` to toggle auth mode during tests.
    -   OptionalAuth middleware alias: `optional.auth` is registered by Core.

## Adding a New Module
1.  Create directory `app/Modules/YourModule`.
2.  Add `module.php` with metadata:
    ```php
    return [
        'name' => 'Your Module',
        'slug' => 'your-module',
        'type' => 'ui', // or 'api'
        'requires' => ['Core'],
        'navigation' => [
            'show' => true,
            'label' => 'Your Module',
            'path' => '/your-module',
        ],
    ];
    ```
3.  Implement module logic.

## Verification
-   Run tests: `php artisan test`
-   Check module status: `php artisan tinker` -> `app(\App\Modules\Core\Support\ModuleManager::class)->status('library-system-shell')`

## Troubleshooting & Workarounds

### Tests Failing with 401 Unauthorized
By default, `AUTH_ENABLED` is set to `true` in `.env`. If your tests do not authenticate a user, they will fail with 401.
**Workaround**: Disable auth in your test class using `CoreTestCase` helpers.

```php
public function test_feature_without_auth(): void
{
    $this->withoutAuth();
    // ...
}

public function test_feature_with_auth(): void
{
    $this->withAuth();
    // ...
}
```

### Module Not Discovered
-   Ensure `module.php` exists in `app/Modules/<ModuleName>/`.
-   Ensure `module.php` returns a valid array with `name`, `slug`, and `type`.
-   Run `php artisan optimize:clear` to clear configuration cache.

### Service Provider Path Issues
When registering routes or views in a Service Provider, ensure you use `__DIR__` correctly relative to the file location.
**Correct**: `$this->loadRoutesFrom(__DIR__.'/../Routes/api.php');` (assuming Provider is in `Providers/`)
