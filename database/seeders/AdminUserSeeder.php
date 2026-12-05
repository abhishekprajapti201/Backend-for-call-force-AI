<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        
        AdminUser::updateOrCreate(
            ['email' => 'admin@callforceai.com'],
            [
                'name' => 'Call Force Super Admin',
                'password' => Hash::make('Admin3456'),
                'role' => 'super_admin',
                'status' => true,
            ]
        );

        
        AdminUser::updateOrCreate(
            ['email' => 'finance@callforceai.com'],
            [
                'name' => 'Call Force Finance',
                'password' => Hash::make('Finance3456'),
                'role' => 'finance',
                'status' => true,
            ]
        );

       
        AdminUser::updateOrCreate(
            ['email' => 'support@callforceai.com'],
            [
                'name' => 'Call Force Support',
                'password' => Hash::make('Support3456'),
                'role' => 'support',
                'status' => true,
            ]
        );
    }
}
