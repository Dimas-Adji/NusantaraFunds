<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->uuid('id_pelanggan')->primary();
            $table->string('nama_pelanggan', 100);
            $table->string('no_hp', 15);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
