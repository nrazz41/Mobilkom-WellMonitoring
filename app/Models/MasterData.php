<?php
// app/Models/MasterData.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterData extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'value',
        'usage_count',
        'is_active',
        'is_custom'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_custom' => 'boolean'
    ];

    // Constants untuk tipe data
    const TYPE_REMARKS = 'remarks';
    const TYPE_FINDING = 'finding';
    const TYPE_ACTION = 'action';
    const TYPE_RESULT = 'result';
    
    // -- KONSTANTA BARU --
    const TYPE_PMCOW = 'pmcow';
    const TYPE_VEHICLE = 'vehicle';
    // -------------------

    /**
     * Ambil data master berdasarkan type
     */
    public static function getByType($type)
    {
        return static::where('type', $type)
            ->where('is_active', true)
            ->orderBy('is_custom') // Item default (false) akan diurutkan lebih dulu
            ->orderBy('usage_count', 'desc')
            ->orderBy('value')
            ->get();
    }

    /**
     * Tambah atau update data master
     */
    public static function addOrUpdateValue($type, $value, $isCustom = true)
    {
        $value = trim($value);
        if (empty($value)) {
            return false;
        }

        // Cari data yang sudah ada
        $masterData = static::where('type', $type)
            ->where('value', $value)
            ->first();

        if ($masterData) {
            // Increment usage count jika sudah ada
            $masterData->increment('usage_count');
            return $masterData;
        } else {
            // Buat baru jika belum ada
            try {
                $masterData = static::create([
                    'type' => $type,
                    'value' => $value,
                    'usage_count' => 1,
                    'is_active' => true,
                    'is_custom' => $isCustom
                ]);
                return $masterData;
            } catch (\Exception $e) {
                // Handle duplicate entry error
                if (str_contains($e->getMessage(), 'Duplicate entry')) {
                    $masterData = static::where('type', $type)
                        ->where('value', $value)
                        ->first();
                    if ($masterData) {
                        $masterData->increment('usage_count');
                        return $masterData;
                    }
                }
                throw $e;
            }
        }
    }

    /**
     * Nonaktifkan item (soft delete)
     */
    public function deactivate()
    {
        $this->update(['is_active' => false]);
        return $this;
    }

    /**
     * Seed data default
     */
    public static function seedDefaultData()
    {
        $defaultData = [
            self::TYPE_REMARKS => [
                'SEEN OFF', 'SEEN INTERMITTEN', 'POWER INTERMITTEN', 'INACTIVE', 
                'CHECK INCLINO', 'CHECK CURRENT', 'BAD AVAILABILITY', 'INCLINO FLAT', 
                'CURRENT FLAT', 'CHECK WELL', 'AP, CLUSTER KEYING'
            ],
            self::TYPE_FINDING => [
                'BAD SWR', 'IC OVER HEAT', 'BOARD MNODE HANG', 'BOARD MNODE BROKEN', 
                'LORA PROBLEM', 'ANTENNA YAGI BROKEN', 'CABLE ANTENNA YAGI BROKEN', 
                'PIGTAIL BROKEN', 'CABLE POWER LOSS', 'RELAY BROKEN', 'BATTERY BACKUP LOW', 
                'ANTENNA OMNI', 'ID ALWAYS TRANSMIT'
            ],
            self::TYPE_ACTION => [
                'REPOINTING ANTENNA', 'CHANGE ANTENNA YAGI', 'CHANGE ANTENNA OMNI', 
                'CALIBRASI INCLINO', 'REPOSISI INCLINO', 'CHANGE INCLINO', 'CHANGE CT', 
                'REPOSISI CT', 'CHANGE IC', 'CHANGE BOARD MNODE', 'CHANGE LORA', 
                'CHANGE RTU COMPLETE', 'INJECT ID', 'REINSTALL CABLE POWER', 
                'CHANGE RELAY', 'CHANGE BATTERY BACKUP', 'CHANGE PIGTAIL', 'INJECT NEW ID & FREQ'
            ],
            self::TYPE_RESULT => [
                'Good', 'Visit Again', 'In Observation', 'Need Change Part'
            ],
            // Data Default untuk PMCOW dan Vehicle (Jika ada)
            self::TYPE_PMCOW => [
                'Team A', 'Team B', 'Team C'
            ],
            self::TYPE_VEHICLE => [
                'LV-01', 'LV-02', 'LV-03'
            ],
        ];

        foreach ($defaultData as $type => $values) {
            foreach ($values as $value) {
                // Hapus data lama yang mungkin ada duplikat (opsional, tergantung migrasi)
                // static::where('type', $type)->where('value', $value)->delete();
                static::addOrUpdateValue($type, $value, false); // false untuk data default
            }
        }
    }
}
