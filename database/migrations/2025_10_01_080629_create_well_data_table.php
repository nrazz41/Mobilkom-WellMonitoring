<?php

// database/migrations/xxxx_create_well_data_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('well_data', function (Blueprint $table) {
            $table->id();
            $table->string('well_name');
            $table->string('well_code');
            $table->string('area')->nullable(); 
            $table->string('cluster')->nullable(); // DIGANTI DARI 'pmcow' KE 'cluster'
            $table->float('availability')->default(0);
            $table->date('report_date');
            $table->timestamps();

            $table->unique(['well_code', 'report_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('well_data');
    }
};