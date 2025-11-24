<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->string('no_hp', 15)->nullable()->after('nama');
            $table->string('email', 100)->nullable()->after('no_hp');
            $table->text('alamat')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'email', 'alamat']);
        });
    }
};
