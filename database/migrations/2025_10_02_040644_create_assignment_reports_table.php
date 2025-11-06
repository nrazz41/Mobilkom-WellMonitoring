<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assignment_reports', function (Blueprint $table) {
            $table->id();
            $table->date('report_date');
            $table->string('cluster_lead');
            $table->string('vehicle_code');
            $table->string('status')->default('In Progress');
            $table->timestamps();
            
            $table->index('report_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_reports');
    }
};