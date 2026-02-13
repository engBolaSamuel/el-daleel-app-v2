# View Debugging & Fix Plan

## Goal Description
Fix the "all views need debugging" issue by addressing the root causes identified in the logs:
1.  **Missing Vite Manifest**: Frontend assets are not built.
2.  **Undefined View Namespace**: The application uses `layouts::` but it's not registered.
3.  **Missing Database Tables**: `provinces` table missing prevents some views from rendering.

## User Review Required
> [!IMPORTANT]
> This plan involves running `npm install` and `npm run build` which may take a few minutes. It also runs database migrations.

## Proposed Changes

### Configuration
#### [MODIFY] [AppServiceProvider.php](file:///c:/Users/bolas/Herd/ElDaleel/app/Providers/AppServiceProvider.php)
- Register the `layouts` view namespace to point to `resources/views/components/layouts` in the `boot` method.
```php
use Illuminate\Support\Facades\View;

public function boot(): void
{
    View::addNamespace('layouts', resource_path('views/components/layouts'));
}
```

### Build & Database
- Run `npm install && npm run build` to generate the Vite manifest.
- Run `php artisan migrate` to create missing tables.
- Run `php artisan optimize:clear` to flush stale cache.

## Verification Plan

### Automated Tests
- Run `php artisan test` (if available) to check for regressions.
- Use `browser` tool to visit:
    - `http://eldaleel.test/` (Home)
    - `http://eldaleel.test/login` (Auth)
    - `http://eldaleel.test/admin` (Dashboard)

### Manual Verification
- Check logs for any new errors after the fix.
