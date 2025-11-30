<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_harian_detail', function (Blueprint $table) {
            $table->uuid('id_detail')->primary();
            $table->uuid('id_stok_harian');
            $table->uuid('id_bahan');
            $table->decimal('stok_awal', 10, 2);
            $table->decimal('stok_masuk', 10, 2)->default(0.00);
            $table->decimal('stok_keluar', 10, 2)->default(0.00);
            $table->decimal('stok_akhir', 10, 2);
            
            $table->foreign('id_stok_harian')->references('id_stok_harian')->on('stok_harian');
            $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_harian_detail');
    }
};
