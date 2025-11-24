<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('jabatan', function (Blueprint $table) {
            $table->decimal('gaji_pokok_dasar', 10, 2)->default(0)->after('nama_jabatan');
            $table->decimal('tunjangan_dasar', 10, 2)->default(0)->after('gaji_pokok_dasar');
            $table->unsignedSmallInteger('periode_kenaikan_bulan')->nullable()->after('tunjangan_dasar');
            $table->decimal('persentase_kenaikan', 5, 2)->default(0)->after('periode_kenaikan_bulan');
        });

        Schema::table('karyawan', function (Blueprint $table) {
            if (Schema::hasColumn('karyawan', 'gaji_pokok')) {
                $table->dropColumn('gaji_pokok');
            }
            if (Schema::hasColumn('karyawan', 'tunjangan')) {
                $table->dropColumn('tunjangan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jabatan', function (Blueprint $table) {
            $table->dropColumn([
                'gaji_pokok_dasar',
                'tunjangan_dasar',
                'periode_kenaikan_bulan',
                'persentase_kenaikan',
            ]);
        });

        Schema::table('karyawan', function (Blueprint $table) {
            $table->decimal('gaji_pokok', 10, 2)->default(0)->after('poto_profile');
            $table->decimal('tunjangan', 10, 2)->default(0)->after('gaji_pokok');
        });
    }
};
