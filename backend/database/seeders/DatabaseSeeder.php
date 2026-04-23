<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $manager = User::query()->updateOrCreate(['email' => 'manager@example.com'], [
            'name' => 'System Manager',
            'password' => Hash::make('Password123!'),
        ]);

        $admin = User::query()->updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'System Admin',
            'password' => Hash::make('Password123!'),
        ]);

        $employee = User::query()->updateOrCreate(['email' => 'employee@example.com'], [
            'name' => 'System Employee',
            'password' => Hash::make('Password123!'),
            'manager_id' => $manager->id,
        ]);

        $rolesByName = Role::query()->pluck('id', 'name');

        $admin->roles()->syncWithoutDetaching([$rolesByName['admin']]);
        $manager->roles()->syncWithoutDetaching([$rolesByName['manager']]);
        $employee->roles()->syncWithoutDetaching([$rolesByName['employee']]);
    }
}
