<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->string('nama_belakang')->nullable()->change();
            $table->string('no_hp')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->string('nama_belakang', 50)->change();
            $table->string('no_hp', 15)->change();
        });
    }
};
