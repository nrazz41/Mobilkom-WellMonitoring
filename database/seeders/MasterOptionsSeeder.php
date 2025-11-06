<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterOptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'remarks' => [
                'table' => 'remark_options',
                'values' => ['SEEN OFF', 'SEEN INTERMITTEN', 'POWER INTERMITTEN', 'INACTIVE', 'CHECK INCLINO', 'CHECK CURRENT', 'BAD AVAILABILITY', 'INCLINO FLAT', 'CURRENT FLAT', 'CHECK WELL', 'AP, CLUSTER KEYING']
            ],
            'findings' => [
                'table' => 'finding_options',
                'values' => ['BAD SWR', 'IC OVER HEAT', 'BOARD MNODE HANG', 'BOARD MNODE BROKEN', 'LORA PROBLEM', 'ANTENNA YAGI BROKEN', 'CABLE ANTENNA YAGI BROKEN', 'PIGTAIL BROKEN', 'CABLE POWER LOSS', 'RELAY BROKEN', 'BATTERY BACKUP LOW', 'ANTENNA OMNI', 'ID ALWAYS TRANSMIT']
            ],
            'actions' => [
                'table' => 'action_options',
                'values' => ['REPOINTING ANTENNA', 'CHANGE ANTENNA YAGI', 'CHANGE ANTENNA OMNI', 'CALIBRASI INCLINO', 'REPOSISI INCLINO', 'CHANGE INCLINO', 'CHANGE CT', 'REPOSISI CT', 'CHANGE IC', 'CHANGE BOARD MNODE', 'CHANGE LORA', 'CHANGE RTU COMPLETE', 'INJECT ID', 'REINSTALL CABLE POWER', 'CHANGE RELAY', 'CHANGE BATTERY BACKUP', 'CHANGE PIGTAIL', 'INJECT NEW ID & FREQ']
            ],
            'results' => [
                'table' => 'result_options',
                'values' => ['Good', 'Visit Again', 'In Observation', 'Need Change Part']
            ]
        ];

        foreach ($data as $category => $info) {
            DB::table($info['table'])->truncate();
            $items = [];
            foreach ($info['values'] as $value) {
                $items[] = [
                    'value' => $value,
                    'is_custom' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table($info['table'])->insert($items);
        }
    }
}