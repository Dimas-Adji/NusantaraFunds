<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan', function (Blueprint $table) {
            $table->uuid('id_jabatan')->primary();
            $table->string('nama_jabatan', 50);
            $table->decimal('gaji_pokok_dasar', 10, 2)->nullable();
            $table->decimal('tunjangan_dasar', 10, 2)->nullable();
            $table->integer('periode_kenaikan_bulan')->nullable();
            $table->decimal('persentase_kenaikan', 5, 2)->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            
            $table->foreign('id_manajer_input')->references('id_user')->on('user');
            $table->foreign('id_manajer_update')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan');
    }
};
