<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembagian_laba_detail', function (Blueprint $table) {
            $table->uuid('id_detail')->primary();
            $table->uuid('id_pembagian_laba');
            $table->uuid('id_user');
            $table->decimal('jumlah', 12, 2);
            $table->datetime('tanggal_diberikan');
            $table->text('keterangan')->nullable();
            
            $table->foreign('id_pembagian_laba')->references('id')->on('pembagian_laba');
            $table->foreign('id_user')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembagian_laba_detail');
    }
};
