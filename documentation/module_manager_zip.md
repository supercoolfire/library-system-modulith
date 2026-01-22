# Module Manager (ZIP Inspector)

## Overview
The Module Manager is a developer tool designed to inspect module ZIP files before installation and view the status of installed modules. It provides a safe way to validate module structure and dependencies without modifying the system.

## Features
-   **Status Dashboard**: View all installed modules, their status (Enabled/Disabled), and type.
-   **ZIP Inspection**: Upload a module ZIP file to validate its structure and metadata.
-   **Dependency Check**: Identifies missing or disabled dependencies for inspected modules.
-   **Manual Installation Guide**: Provides step-by-step instructions for installing valid modules.

## Usage

### Accessing the Manager
1.  Ensure `AUTH_ENABLED` is configured as needed (manager is protected by OptionalAuth).
2.  Navigate to `/module-manager` in your browser.
3.  Or click "Module Manager" on the home page if enabled.

### Inspecting a Module
1.  Click "Choose File" in the "Inspect Module ZIP" card.
2.  Select a valid module ZIP file.
3.  Click "Validate ZIP".
4.  Review the inspection results:
    -   ✅ **Structure Valid**: All required directories exist.
    -   ℹ️ **Metadata**: Displays the module's `module.php` content.
    -   🔗 **Dependencies**: Lists required modules and their status in the current system.

### Installing a Module (Manual)
The Module Manager **does not** install modules automatically. To install a validated module:
1.  Extract the ZIP content to `app/Modules/<ModuleName>/`.
2.  Run migrations: `php artisan migrate`.
3.  Run tests: `php artisan test`.

## API Endpoints

### Get Module Status
`GET /api/system/modules`
Returns a JSON object containing total, enabled, and disabled counts, along with the list of modules.

### Validate ZIP
`POST /api/system/modules/zip/validate`
-   **Body**: `multipart/form-data` with `module_zip` file.
-   **Response**: JSON object with validation results.

### Example Responses

#### 1. Get Module Status
```json
{
    "total": 3,
    "enabled": 2,
    "disabled": 1,
    "modules": {
        "Core": {
            "name": "Core Module",
            "slug": "core",
            "type": "system",
            "status": "enabled",
            "requires": []
        },
        "ModuleManager": {
            "name": "Module Manager",
            "slug": "module-manager",
            "type": "tool",
            "status": "enabled",
            "requires": ["Core"]
        },
        "Books": {
            "name": "Book Management",
            "slug": "books",
            "type": "ui",
            "status": "disabled",
            "requires": ["Core", "Auth"]
        }
    }
}
```

#### 2. Validate ZIP (Success)
```json
{
    "status": "success",
    "module_name": "Books",
    "metadata": {
        "name": "Book Management",
        "slug": "books",
        "type": "ui",
        "requires": ["Core"]
    },
    "structure_valid": true,
    "missing_folders": [],
    "dependencies": {
        "Core": {
            "status": "present",
            "enabled": true
        }
    }
}
```

#### 3. Validate ZIP (Error - Invalid Structure)
```json
{
    "status": "error",
    "message": "Could not detect module structure. Ensure \"app/Modules/<ModuleName>/module.php\" exists."
}
```

## Security
-   This module is intended for **developer use**.
-   Ensure it is disabled in production or restricted to admin users via middleware if deployed.

## Troubleshooting & Workarounds

### ZIP Validation Fails on Valid Module
**Issue**: The inspector claims "Invalid ZIP file" or "Could not detect module structure".
**Cause**: The ZIP file might not have the correct root structure.
**Workaround**: Ensure the ZIP preserves the full path `app/Modules/<ModuleName>/...`.
-   **Correct**: `app/Modules/Books/module.php` inside the ZIP.
-   **Incorrect**: `Books/module.php` or just `module.php` at the root of the ZIP.

### Metadata Parsing Error
**Issue**: "Invalid or missing module.php".
**Cause**: The `module.php` file might contain syntax errors or relies on external classes not loaded during inspection.
**Workaround**: Ensure `module.php` is a simple array return with no complex logic or imports.

### 401 Unauthorized when Uploading
**Issue**: API requests fail with 401.
**Workaround**: Ensure you are authenticated or set `AUTH_ENABLED=false` in `.env` during development/testing.

### Vite Manifest Not Found
**Issue**: `Illuminate\Foundation\ViteManifestNotFoundException` - Vite manifest not found.
**Cause**: The frontend assets have not been compiled, so `manifest.json` is missing.
**Workaround**: Run the build command to generate assets:
```bash
pnpm install && pnpm run build
```
For active development with hot reload, use `pnpm run dev` in a separate terminal.
