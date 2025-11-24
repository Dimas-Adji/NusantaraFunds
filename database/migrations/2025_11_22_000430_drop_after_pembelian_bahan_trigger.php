<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_pembelian_bahan_insert');
    }

    public function down(): void
    {
        // Biarkan kosong: kita tidak mengembalikan trigger lama secara otomatis.
    }
};
