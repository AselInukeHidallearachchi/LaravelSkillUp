<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::query()->upsert([
            [
                'name' => 'employee',
                'description' => 'Can create and manage own requests.',
            ],
            [
                'name' => 'manager',
                'description' => 'Can review requests submitted by direct reports.',
            ],
            [
                'name' => 'admin',
                'description' => 'Can manage all requests, users, and categories.',
            ],
        ], ['name'], ['description']);
    }
}
