<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pmcows', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('well_reports', function (Blueprint $table) {
            $table->foreignId('pmcow_id')->nullable()->constrained('pmcows')->nullOnDelete();
            $table->date('report_date')->default(now());
        });
    }

    public function down(): void
    {
        Schema::table('well_reports', function (Blueprint $table) {
            $table->dropForeign(['pmcow_id']);
            $table->dropColumn(['pmcow_id', 'report_date']);
        });
        Schema::dropIfExists('pmcows');
    }
};
