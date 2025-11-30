<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_laba_rugi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('bulan');
            $table->integer('tahun');
            $table->decimal('total_pendapatan', 12, 2);
            $table->decimal('total_pengeluaran', 12, 2);
            $table->decimal('laba_rugi', 12, 2);
            $table->datetime('tanggal_rekap');
            $table->date('tanggal_awal');
            $table->date('tanggal_akhir');
            
            $table->index(['bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_laba_rugi');
    }
};
