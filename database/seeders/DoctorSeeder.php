<?php
namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'doctor')->first();

        Doctor::create([
            'user_id'          => $user->id,
            'name'             => 'Dr. Rajesh Kumar',
            'specialization'   => 'General Medicine',
            'qualification'    => 'MBBS, MD',
            'phone'            => '9876543210',
            'email'            => 'doctor@hospital.com',
            'consultation_fee' => 500,
            'status'           => 'active',
        ]);
    }
}