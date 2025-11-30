<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonus_karyawan', function (Blueprint $table) {
            $table->uuid('id_bonus')->primary();
            $table->uuid('id_karyawan');
            $table->decimal('jumlah_bonus', 10, 2);
            $table->date('bulan');
            $table->enum('tipe_bonus', ['regular', 'reward tepat waktu', 'bonus manual']);
            $table->text('keterangan_bonus')->nullable();
            $table->datetime('tanggal_terjadi')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->datetime('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            
            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan');
            $table->foreign('id_manajer_input')->references('id_user')->on('user');
            $table->foreign('id_manajer_update')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonus_karyawan');
    }
};
