<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->uuid('id_bahan')->primary();
            $table->string('nama_bahan', 100);
            $table->string('satuan', 20);
            $table->decimal('stok', 10, 2)->default(0.00);
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('bahan_baku');
    }
};
