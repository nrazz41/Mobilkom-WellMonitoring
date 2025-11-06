<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('assignment_details', function (Blueprint $table) {
            // Ubah tipe data dari string ke text untuk menyimpan multiple values
            $table->text('remarks')->nullable()->change();
            $table->text('finding')->nullable()->change();
            $table->text('action')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('assignment_details', function (Blueprint $table) {
            $table->string('remarks', 255)->nullable()->change();
            $table->string('finding', 255)->nullable()->change();
            $table->string('action', 255)->nullable()->change();
        });
    }
};