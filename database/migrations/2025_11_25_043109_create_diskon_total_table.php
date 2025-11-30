<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diskon_total', function (Blueprint $table) {
            $table->uuid('id_diskon')->primary();
            $table->decimal('min_total', 10, 2);
            $table->decimal('max_total', 10, 2)->nullable();
            $table->decimal('persen_diskon', 5, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diskon_total');
    }
};
