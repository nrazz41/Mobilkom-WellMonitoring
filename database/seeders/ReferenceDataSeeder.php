<?php

namespace Database\Seeders;

use App\Models\ReferenceData;
use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $remarks = [
            'SEEN OFF', 'SEEN INTERMITTEN', 'POWER INTERMITTEN', 'INACTIVE', 'CHECK INCLINO', 
            'CHECK CURRENT', 'BAD AVAILABILITY', 'INCLINO FLAT', 'CURRENT FLAT', 'CHECK WELL', 
            'AP, CLUSTER KEYING'
        ];

        $findings = [
            'BAD SWR', 'IC OVER HEAT', 'BOARD MNODE HANG', 'BOARD MNODE BROKEN', 'LORA PROBLEM', 
            'ANTENNA YAGI BROKEN', 'CABLE ANTENNA YAGI BROKEN', 'PIGTAIL BROKEN', 'CABLE POWER LOSS', 
            'RELAY BROKEN', 'BATTERY BACKUP LOW', 'ANTENNA OMNI', 'ID ALWAYS TRANSMIT'
        ];

        $actions = [
            'REPOINTING ANTENNA', 'CHANGE ANTENNA YAGI', 'CHANGE ANTENNA OMNI', 'CALIBRASI INCLINO', 
            'REPOSISI INCLINO', 'CHANGE INCLINO', 'CHANGE CT', 'REPOSISI CT', 'CHANGE IC', 
            'CHANGE BOARD MNODE', 'CHANGE LORA', 'CHANGE RTU COMPLETE', 'INJECT ID', 
            'REINSTALL CABLE POWER', 'CHANGE RELAY', 'CHANGE BATTERY BACKUP', 'CHANGE PIGTAIL', 
            'INJECT NEW ID & FREQ'
        ];

        $data = collect();

        // Mengumpulkan dan menormalisasi data
        foreach ($remarks as $name) {
            $data->push(['category' => 'remarks', 'name' => trim(strtoupper($name))]);
        }

        foreach ($findings as $name) {
            $data->push(['category' => 'finding', 'name' => trim(strtoupper($name))]);
        }

        foreach ($actions as $name) {
            $data->push(['category' => 'action', 'name' => trim(strtoupper($name))]);
        }

        // Masukkan data sekaligus ke tabel reference_data
        ReferenceData::insert($data->toArray());
    }
}
