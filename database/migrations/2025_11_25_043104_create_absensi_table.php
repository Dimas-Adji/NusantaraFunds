<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->uuid('id_absensi')->primary();
            $table->uuid('id_karyawan');
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->enum('status_hadir', ['hadir', 'tidak hadir']);
            $table->text('keterangan_absen')->nullable();
            $table->integer('terlambat_menit')->default(0);
            $table->decimal('potongan_terlambat', 10, 2)->default(0.00);
            $table->decimal('potongan_absen', 10, 2)->default(0.00);
            $table->enum('jenis_absen', ['alpha', 'sakit', 'izin', 'cuti'])->default('alpha');
            $table->string('bukti_sakit', 255)->nullable();
            
            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan');
            $table->index(['id_karyawan', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
