# Seeder Setup Fix

The `DatabaseSeeder` and `UserFactory` are currently using the default Laravel structure which assumes models are in `App\Models`. However, the `User` model is located in `App\Modules\Auth\Models`. Additionally, `GeographySeeder` is not being called.

## User Review Required
None.

## Proposed Changes

### Database Seeders
#### [MODIFY] [DatabaseSeeder.php](file:///c:/xampp/htdocs/El_Daleel/database/seeders/DatabaseSeeder.php)
- Update `use App\Models\User;` to `use App\Modules\Auth\Models\User;`
- Add `$this->call(GeographySeeder::class);` to the `run` method.

### Database Factories
#### [MODIFY] [UserFactory.php](file:///c:/xampp/htdocs/El_Daleel/database/factories/UserFactory.php)
- Add `protected $model = \App\Modules\Auth\Models\User::class;` property to explicitly link the factory to the correct model.
- Update docblock to reflect the correct model.

## Verification Plan

### Automated Tests
- Run `php artisan db:seed` to verify that seeding works without errors.
- Verify that users and geography data are inserted into the database.
