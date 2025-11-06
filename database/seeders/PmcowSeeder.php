<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PmcowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pmcows')->insert([
            ['name' => 'ALDI HAFIDZ'],
            ['name' => 'DEDE AGUSTIAN'],
            ['name' => 'DERMANSYAH R'],
            ['name' => 'HERIDION'],
            ['name' => 'KOLIK SUBAGIO'],
            ['name' => 'MULIANIS'],
            ['name' => 'RISDI KARDI'],
            ['name' => 'SAFRI UTOMO '],
            ['name' => 'SUGENG HARIADI'],
            ['name' => 'SYAFRIL'],
            ['name' => 'SUJONO'],
            ['name' => 'TRI SATRIO W'],
            ['name' => 'IFHAN'],
        ]);
    }
}