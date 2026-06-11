<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin User',       'email' => 'admin@hospital.com',       'role' => 'admin'],
            ['name' => 'Dr. Rajesh Kumar', 'email' => 'doctor@hospital.com',      'role' => 'doctor'],
            ['name' => 'Nurse Priya',      'email' => 'nurse@hospital.com',       'role' => 'nurse'],
            ['name' => 'Receptionist Devi','email' => 'reception@hospital.com',   'role' => 'receptionist'],
        ];

        foreach ($users as $u) {
            User::create([
                'name'     => $u['name'],
                'email'    => $u['email'],
                'password' => Hash::make('password123'),
                'role'     => $u['role'],
                'status'   => 'active',
            ]);
        }
    }
}