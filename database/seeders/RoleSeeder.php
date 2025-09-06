<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Full system access and management capabilities'
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
                'description' => 'Can manage appointments and view schedules'
            ],
            [
                'name' => 'Customer',
                'slug' => 'customer',
                'description' => 'Can book and manage their own appointments'
            ]
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
