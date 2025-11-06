<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Membuat dua tabel: well_reports (untuk data laporan) dan reference_data (untuk opsi dropdown dinamis).
     */
    public function up(): void
    {
        // Tabel utama untuk menyimpan laporan harian well
        Schema::create('well_reports', function (Blueprint $table) {
            $table->id();
            $table->string('well_name');
            $table->string('id_well');
            $table->unsignedSmallInteger('fod')->nullable(); // Foreign Object Debris
            
            
            // Kolom dinamis yang akan diisi dari data referensi atau input baru
            $table->string('remarks')->nullable();
            $table->string('finding')->nullable();
            $table->string('action')->nullable();
            
            $table->string('result')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // Tabel untuk menyimpan data referensi Problem, Finding, Action (Dropdown Dinamis)
        Schema::create('reference_data', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50); // Contoh: 'problem', 'finding', 'action'
            $table->string('name'); 
            // Batasan UNIQUE untuk memastikan tidak ada duplikasi opsi pada kategori yang sama.
            // Ini akan diproses oleh Controller untuk menghindari Error 1062.
            $table->unique(['category', 'name']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('well_reports');
        Schema::dropIfExists('reference_data');
    }
};
