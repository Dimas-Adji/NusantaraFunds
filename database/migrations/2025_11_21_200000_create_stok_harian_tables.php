<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_harian', function (Blueprint $table) {
            $table->string('id_stok_harian', 36)->primary();
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->uuid('id_manajer_input')->nullable();
            $table->uuid('id_manajer_update')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique('tanggal');
            $table->foreign('id_manajer_input')->references('id_user')->on('user')->nullOnDelete();
            $table->foreign('id_manajer_update')->references('id_user')->on('user')->nullOnDelete();
        });

        Schema::create('stok_harian_detail', function (Blueprint $table) {
            $table->string('id_detail', 36)->primary();
            $table->string('id_stok_harian', 36);
            $table->string('id_bahan', 36);
            $table->decimal('stok_akhir', 10, 2);
            $table->text('catatan')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_stok_harian')->references('id_stok_harian')->on('stok_harian')->cascadeOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku')->cascadeOnDelete();

            $table->unique(['id_stok_harian', 'id_bahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_harian_detail');
        Schema::dropIfExists('stok_harian');
    }
};
