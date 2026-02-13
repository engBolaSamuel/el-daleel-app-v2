# Seeder Verification Success

The database seeding issue has been resolved.

## Issues Found and Fixed

1.  **Model Namespace**: `DatabaseSeeder` referenced `App\Models\User`, but the model is in `App\Modules\Auth\Models\User`.
2.  **Factory Association**: The `User` model did not explicitly point to `UserFactory`, causing a "Class not found" error.
3.  **Missing Seeder Call**: `GeographySeeder` was not being called.

## Resolution

-   **Updated `DatabaseSeeder.php`**: Corrected the namespace and added `GeographySeeder` call.
-   **Updated `UserFactory.php`**: Set the `$model` property.
-   **Updated `User.php`**: Added `newFactory()` method to explicitly link to `UserFactory`.

## Verification Result

Ran `php artisan db:seed --class=DatabaseSeeder` successfully:

```
INFO  Seeding database.

Database\Seeders\GeographySeeder  RUNNING
Database\Seeders\GeographySeeder  21 ms DONE
```
