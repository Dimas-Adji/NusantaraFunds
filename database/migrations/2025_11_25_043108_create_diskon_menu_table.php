<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diskon_menu', function (Blueprint $table) {
            $table->uuid('id_diskon')->primary();
            $table->uuid('id_menu');
            $table->integer('min_jumlah');
            $table->decimal('persen_diskon', 5, 2);
            
            $table->foreign('id_menu')->references('id_menu')->on('menu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diskon_menu');
    }
};
