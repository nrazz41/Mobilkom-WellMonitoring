<?php
// database/migrations/2024_01_01_000002_add_is_custom_to_master_data_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsCustomToMasterDataTable extends Migration
{
    public function up()
    {
        Schema::table('master_data', function (Blueprint $table) {
            if (!Schema::hasColumn('master_data', 'is_custom')) {
                $table->boolean('is_custom')->default(true)->after('is_active');
            }
        });
    }

    public function down()
    {
        Schema::table('master_data', function (Blueprint $table) {
            $table->dropColumn('is_custom');
        });
    }
}