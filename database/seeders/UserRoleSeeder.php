<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'user',
            'admin',
            'doctor',
            'nurse',
            'lab',
            'pharmacist',
            'receptionist',
            'accountant'
        ];

        foreach ($roles as $role) {
            User::firstOrCreate(
                ['email' => $role . '@gmail.com'],
                [
                    'name' => ucfirst($role) . ' User',
                    'role' => $role,
                    'password' => Hash::make('12345678'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
