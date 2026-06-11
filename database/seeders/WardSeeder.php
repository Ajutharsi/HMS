<?php
namespace Database\Seeders;

use App\Models\Bed;
use App\Models\Ward;
use Illuminate\Database\Seeder;

class WardSeeder extends Seeder
{
    public function run(): void
    {
        $wards = [
            ['ward_name' => 'General Ward',   'ward_type' => 'general',   'total_beds' => 10],
            ['ward_name' => 'ICU',            'ward_type' => 'icu',       'total_beds' => 5],
            ['ward_name' => 'Emergency Ward', 'ward_type' => 'emergency', 'total_beds' => 8],
            ['ward_name' => 'Private Ward',   'ward_type' => 'private',   'total_beds' => 6],
        ];

        foreach ($wards as $w) {
            $ward = Ward::create([
                'ward_name'  => $w['ward_name'],
                'ward_type'  => $w['ward_type'],
                'total_beds' => $w['total_beds'],
                'status'     => 'active',
            ]);

           
            for ($i = 1; $i <= $w['total_beds']; $i++) {
                Bed::create([
                    'ward_id'    => $ward->id,
                    'bed_number' => $w['ward_name'][0] . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'status'     => 'available',
                ]);
            }
        }
    }
}