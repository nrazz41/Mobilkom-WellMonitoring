<?php
// database/migrations/2024_01_01_000001_create_master_data_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterDataTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('master_data', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['remarks', 'finding', 'action', 'result']);
            $table->string('value', 500);
            $table->integer('usage_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Unique constraint untuk menghindari duplikasi
            $table->unique(['type', 'value']);
            
            // Index untuk performa query
            $table->index(['type', 'is_active']);
            $table->index(['type', 'usage_count']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('master_data');
    }
}