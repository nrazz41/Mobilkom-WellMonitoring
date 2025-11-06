<?php
// database/migrations/2024_01_01_000000_add_custom_fields_to_assignment_details_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomFieldsToAssignmentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('assignment_details', function (Blueprint $table) {
            // Cek dulu apakah kolom sudah ada sebelum menambahkan
            if (!Schema::hasColumn('assignment_details', 'remarks')) {
                $table->text('remarks')->nullable()->after('is_manual');
            }
            
            if (!Schema::hasColumn('assignment_details', 'finding')) {
                $table->text('finding')->nullable()->after('remarks');
            }
            
            if (!Schema::hasColumn('assignment_details', 'action')) {
                $table->text('action')->nullable()->after('finding');
            }
            
            if (!Schema::hasColumn('assignment_details', 'result')) {
                $table->text('result')->nullable()->after('action');
            }
            
            if (!Schema::hasColumn('assignment_details', 'note')) {
                $table->text('note')->nullable()->after('result');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('assignment_details', function (Blueprint $table) {
            // Hapus kolom jika rollback
            $table->dropColumn(['remarks', 'finding', 'action', 'result', 'note']);
        });
    }
}