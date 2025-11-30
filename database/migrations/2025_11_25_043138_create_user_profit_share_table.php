<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profit_share', function (Blueprint $table) {
            $table->uuid('id_share')->primary();
            $table->uuid('id_user');
            $table->enum('role', ['owner', 'manajer']);
            $table->decimal('persen', 5, 2);
            $table->tinyInteger('aktif')->default(1);
            $table->integer('periode_bulan')->nullable();
            $table->integer('periode_tahun')->nullable();
            
            $table->foreign('id_user')->references('id_user')->on('user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profit_share');
    }
};
