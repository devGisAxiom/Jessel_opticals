<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'permissions' => ['all'],
                'status' => 'active'
            ],
            [
                'name' => 'salesperson',
                'permissions' => ['view_products', 'view_orders', 'view_purchases', 'view_reports'],
                'status' => 'active'
            ],
            [
                'name' => 'manager',
                'permissions' => ['view_products', 'edit_products', 'view_orders', 'view_purchases', 'view_reports', 'manage_users'],
                'status' => 'active'
            ]
        ];

        foreach ($roles as $roleData) {
            Role::create($roleData);
        }

        $this->command->info('Roles seeded successfully!');
    }
}
