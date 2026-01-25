# LibrarySystemShell (Module 0.1) — Developer Runbook

## 1. Purpose
Provides the project-level Home/Landing UI at `/` before any business modules exist. Renders Core-driven navigation and an intentional empty-state when no UI modules are enabled.

## 2. Relationship to Core (Module 0)
- Depends on Core for module discovery, enablement, and navigation metadata.
- Does not implement auth logic; uses Core’s `optional.auth` middleware alias.
- Does not discover modules; relies on Core `ModuleManager`.

## 3. Why Home Page Is NOT in Core
Core remains project-agnostic. Branding and the Home page are project-specific concerns. LibrarySystemShell owns `/` for this project only.

## 4. Empty-State Behavior
- When no UI modules are enabled, the Home shows a clear empty-state panel.
- When UI modules exist with `navigation.show=true`, they appear as cards driven by Core metadata.

## 5. Automatic Appearance of Business Modules
- Modules expose `app/Modules/<ModuleName>/module.php` with:
  - `type: 'ui'`
  - `navigation.show: true`
  - `navigation.label: '<Label>'`
  - `navigation.path: '/<route>'`
- Core `ModuleManager` reads metadata and surfaces navigation automatically.

## 6. Safe Branding Customization
- Update project identity in `app/Modules/LibrarySystemShell/module.php`:
  - `name`: project name (e.g., `library-system3`)
  - `description`: short project description
- The header may display `documentation/core.png` via `/assets/core.png`. Replace the image file to customize branding if desired.

## 7. Running Tests
```bash
composer install
php artisan test
```
Tests cover:
- Core/module discovery and enablement
- OptionalAuth middleware alias availability
- Home page renders under both `AUTH_ENABLED=true/false`

## 8. Module Structure
```
app/Modules/LibrarySystemShell/
  Http/Controllers/Web/HomeController.php
  Providers/LibrarySystemShellServiceProvider.php
  Routes/web.php
  module.php
resources/views/library-system-shell/home.blade.php
```

## 9. Enablement & Routing
- Shell registers routes only if Core `ModuleManager::enabled('library-system-shell')` is true.
- Fallback to Laravel default welcome page when shell is disabled.

## 10. Metadata (module.php)
```php
return [
  'name' => 'Library System',
  'slug' => 'library-system-shell',
  'type' => 'ui',
  'requires' => ['core'],
  'description' => 'Project-level Home / Landing UI and empty-state.',
  'navigation' => [
    'show' => false,
  ],
];
```

## 11. Notes
- Do not add business logic to this module.
- Do not override Core navigation logic.
- Keep content deterministic and copy-paste safe.
