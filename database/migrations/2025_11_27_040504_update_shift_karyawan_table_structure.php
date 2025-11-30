<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('shift_karyawan', function (Blueprint $table) {
            // Add new columns only if they don't exist
            if (!Schema::hasColumn('shift_karyawan', 'hari')) {
                $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'])->after('id_shift');
            }
            if (!Schema::hasColumn('shift_karyawan', 'jam_masuk')) {
                $table->time('jam_masuk')->after('hari');
            }
            if (!Schema::hasColumn('shift_karyawan', 'jam_keluar')) {
                $table->time('jam_keluar')->after('jam_masuk');
            }
            if (!Schema::hasColumn('shift_karyawan', 'keterangan_shift')) {
                $table->text('keterangan_shift')->nullable()->after('jam_keluar');
            }
            if (!Schema::hasColumn('shift_karyawan', 'tanggal_terjadi')) {
                $table->datetime('tanggal_terjadi')->nullable()->after('keterangan_shift');
            }
            
            // Drop old columns only if they exist
            if (Schema::hasColumn('shift_karyawan', 'nama_shift')) {
                $table->dropColumn('nama_shift');
            }
            if (Schema::hasColumn('shift_karyawan', 'jam_mulai')) {
                $table->dropColumn('jam_mulai');
            }
            if (Schema::hasColumn('shift_karyawan', 'jam_selesai')) {
                $table->dropColumn('jam_selesai');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift_karyawan', function (Blueprint $table) {
            // Add back old columns
            $table->string('nama_shift', 50)->after('id_shift');
            $table->time('jam_mulai')->after('nama_shift');
            $table->time('jam_selesai')->after('jam_mulai');
            
            // Drop new columns
            $table->dropColumn(['hari', 'jam_masuk', 'jam_keluar', 'keterangan_shift', 'tanggal_terjadi']);
        });
    }
};
