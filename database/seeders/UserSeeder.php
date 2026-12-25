<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Administrator',
                'username' => 'superadmin',
                'email' => 'superadmin@company.com',
                'password' => Hash::make('SuperAdmin123!'),
                'role' => 'Super Admin',
                'is_active' => true,
            ],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@company.com',
                'password' => Hash::make('Admin123!'),
                'role' => 'Admin',
                'is_active' => true,
            ],
            [
                'name' => 'Manager',
                'username' => 'manager',
                'email' => 'manager@company.com',
                'password' => Hash::make('Manager123!'),
                'role' => 'Manager',
                'is_active' => true,
            ],
            [
                'name' => 'Leader Production',
                'username' => 'leader.production',
                'email' => 'production@company.com',
                'password' => Hash::make('Production123!'),
                'role' => 'Leader Production',
                'is_active' => true,
            ],
            [
                'name' => 'Leader LQC',
                'username' => 'leader.lqc',
                'email' => 'lqc@company.com',
                'password' => Hash::make('Lqc123!'),
                'role' => 'Leader LQC',
                'is_active' => true,
            ],
            [
                'name' => 'Leader QCA',
                'username' => 'leader.qca',
                'email' => 'qca@company.com',
                'password' => Hash::make('Qca123!'),
                'role' => 'Leader QCA',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['username' => $user['username']],
                array_merge($user, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
