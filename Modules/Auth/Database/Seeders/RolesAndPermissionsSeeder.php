<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Modules\Auth\Models\Admin;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles (or get existing)
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $merchantRole = Role::firstOrCreate(['name' => 'Merchant', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'web']);
        $employeeRole = Role::firstOrCreate(['name' => 'Employee', 'guard_name' => 'web']);

        // Create Super Admin User
        $adminFn = 'Super';
        $adminLn = 'Admin';
        $adminEmail = 'admin@eldalil.com';
        
        // Ensure we don't duplicate
        if (!User::where('email', $adminEmail)->exists()) {
            $user = User::create([
                'name' => "$adminFn $adminLn",
                'email' => $adminEmail,
                'password' => Hash::make('password'), // Default password
                'email_verified_at' => now(),
            ]);

            $user->assignRole($superAdminRole);
            
            $this->command->info("Super Admin created: $adminEmail / password");
        }
    }
}
