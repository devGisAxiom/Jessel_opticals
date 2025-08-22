<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $salespersonRole = Role::where('name', 'salesperson')->first();

        // Create admin user
        User::create([
            'name' => 'Rajesh Kumar',
            'username' => 'rajesh_admin',
            'email' => 'rajesh@optics.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        // Create salesperson users
        $salespeople = [
            [
                'name' => 'Priya Sharma',
                'username' => 'priya_sharma',
                'email' => 'priya@optics.com',
                'role_id' => $salespersonRole->id,
            ],
            [
                'name' => 'Amit Patel',
                'username' => 'amit_patel',
                'email' => 'amit@optics.com',
                'role_id' => $salespersonRole->id,
            ],
            [
                'name' => 'Neha Singh',
                'username' => 'neha_singh',
                'email' => 'neha@optics.com',
                'role_id' => $salespersonRole->id,
            ],
            [
                'name' => 'Vikram Malhotra',
                'username' => 'vikram_malhotra',
                'email' => 'vikram@optics.com',
                'role_id' => $salespersonRole->id,
            ],
            [
                'name' => 'Anjali Desai',
                'username' => 'anjali_desai',
                'email' => 'anjali@optics.com',
                'role_id' => $salespersonRole->id,
            ],
        ];

        foreach ($salespeople as $salesperson) {
            User::create([
                'name' => $salesperson['name'],
                'username' => $salesperson['username'],
                'email' => $salesperson['email'],
                'password' => Hash::make('password'),
                'role_id' => $salesperson['role_id'],
            ]);
        }

        echo "Users seeded successfully!\n";
    }
}
