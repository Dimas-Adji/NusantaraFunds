<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shift_karyawan', function (Blueprint $table) {
            $table->string('nama_shift', 100)->nullable()->after('id_shift');
        });
    }

    public function down(): void
    {
        Schema::table('shift_karyawan', function (Blueprint $table) {
            $table->dropColumn('nama_shift');
        });
    }
};
