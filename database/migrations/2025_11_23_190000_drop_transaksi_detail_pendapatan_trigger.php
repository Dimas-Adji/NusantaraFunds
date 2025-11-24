<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_transaksi_detail_insert');
    }

    public function down(): void
    {
        // Trigger tidak dikembalikan karena pencatatan pendapatan per detail transaksi sudah diganti ke mekanisme tutup kasir.
    }
};
