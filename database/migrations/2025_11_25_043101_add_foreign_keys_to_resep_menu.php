<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep_menu', function (Blueprint $table) {
            // Check if foreign key already exists before adding it
            $foreignKeys = \Illuminate\Support\Facades\DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'resep_menu' AND COLUMN_NAME = 'id_bahan' AND REFERENCED_TABLE_NAME IS NOT NULL");
            
            if (empty($foreignKeys)) {
                $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resep_menu', function (Blueprint $table) {
            $table->dropForeign(['id_bahan']);
        });
    }
};
