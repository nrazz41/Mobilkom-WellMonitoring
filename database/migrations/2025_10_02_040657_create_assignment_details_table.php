<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assignment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('assignment_reports')->onDelete('cascade');
            $table->string('well_code');
            $table->string('well_name');
            $table->string('cluster');
            $table->string('fod')->nullable();
            
            // Data availability
            $table->float('availability_today')->default(0);
            $table->float('previous_availability')->default(0);
            
            // Field untuk input lapangan
            $table->string('remarks')->nullable();
            $table->text('finding')->nullable();
            $table->string('action')->nullable();
            $table->string('result')->nullable();
            $table->text('note')->nullable();
            
            // Status
            $table->boolean('is_visited')->default(false);
            $table->boolean('is_manual')->default(false); // Flag untuk well manual/ad-hoc
            
            $table->timestamps();

            // Index untuk performa
            $table->index('well_code');
            $table->index('report_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_details');
    }
};