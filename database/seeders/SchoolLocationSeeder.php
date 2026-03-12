<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchoolLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lat = env('SCHOOL_LATITUDE', '-6.9204097');
        $lng = env('SCHOOL_LONGITUDE', '107.604126');
        $radius = env('ATTENDANCE_RADIUS', 50);

        if (\App\Models\SchoolLocation::count() === 0) {
            \App\Models\SchoolLocation::create([
                'name' => 'Kampus Utama',
                'latitude' => $lat,
                'longitude' => $lng,
                'radius' => $radius,
            ]);
        }
    }
}
