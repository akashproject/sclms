<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->call([
            PermissonSeeder::class,
            TimezoneSeeder::class,
            IndiaStateCitySeeder::class,
            MenuSeeder::class,
        ]);

        // Temporarily clear team ID so we can create global roles
        setPermissionsTeamId(null);

        // Create the global super-admin role
        $role = Role::firstOrCreate([
            'name' => 'super-admin',
            'institute_id' => null,
        ]);
        $role->givePermissionTo(Permission::all());

        // Create the global institute-admin role
        $instituteAdminRole = Role::firstOrCreate([
            'name' => 'institute-admin',
            'institute_id' => null,
        ]);

        // Create the global moderator role
        $moderatorRole = Role::firstOrCreate([
            'name' => 'moderator',
            'institute_id' => null,
        ]);

        // Create or get the specific user
        $user = User::firstOrCreate(
            ['mobile' => '6290565997'],
            [
                'name' => 'Akash Dutta',
                'email' => 'akashdutta@example.com',
                'password' => Hash::make('SE~you@9062'),
                'institute_id' => null,
            ]
        );

        // Assign the super-admin role to the user
        $user->assignRole($role);
    }
}
