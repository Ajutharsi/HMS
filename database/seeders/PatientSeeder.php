<?php
namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            ['name' => 'Arun Kumar',   'phone' => '9876501001', 'gender' => 'male',   'blood_group' => 'B+'],
            ['name' => 'Meena Devi',   'phone' => '9876501002', 'gender' => 'female', 'blood_group' => 'O+'],
            ['name' => 'Suresh Babu',  'phone' => '9876501003', 'gender' => 'male',   'blood_group' => 'A+'],
            ['name' => 'Lakshmi S',    'phone' => '9876501004', 'gender' => 'female', 'blood_group' => 'AB+'],
            ['name' => 'Vijay Anand',  'phone' => '9876501005', 'gender' => 'male',   'blood_group' => 'O-'],
        ];

        foreach ($patients as $p) {
            Patient::create([
                'name'         => $p['name'],
                'phone'        => $p['phone'],
                'gender'       => $p['gender'],
                'blood_group'  => $p['blood_group'],
                'dob'          => '1990-01-01',
                'status'       => 'active',
                'patient_type' => 'op',
            ]);
        }
    }
}