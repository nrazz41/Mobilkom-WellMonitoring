<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('vehicle_codes')->insert([
            ['code' => 'LV-07'],
            ['code' => 'LV-08'],
            ['code' => 'LV-10'],
            ['code' => 'LV-11'],
            ['code' => 'LV-12'],
            ['code' => 'LV-13'],
            ['code' => 'LV-15'],
        ]);
    }
}