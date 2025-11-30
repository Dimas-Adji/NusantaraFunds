<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji_bulanan', function (Blueprint $table) {
            $table->uuid('id_gaji')->primary();
            $table->uuid('id_karyawan');
            $table->date('bulan');
            $table->decimal('gaji_pokok', 10, 2);
            $table->decimal('tunjangan', 10, 2)->default(0.00);
            $table->decimal('total_bonus', 10, 2)->default(0.00);
            $table->decimal('total_potongan', 10, 2)->default(0.00);
            $table->decimal('gaji_bersih', 10, 2);
            
            $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan');
            $table->unique(['id_karyawan', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji_bulanan');
    }
};
