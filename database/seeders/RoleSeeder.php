<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['id' => 1, 'name' => 'buyer', 'description' => 'Can browse and purchase livestock'],
            ['id' => 2, 'name' => 'seller', 'description' => 'Can list and manage livestock for sale'],
            ['id' => 3, 'name' => 'transporter', 'description' => 'Can provide transportation services'],
            ['id' => 4, 'name' => 'admin', 'description' => 'Full system access and management'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}