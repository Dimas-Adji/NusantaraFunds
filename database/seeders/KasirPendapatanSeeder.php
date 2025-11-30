<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KasirPendapatanSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah kategori "Penjualan Kasir" sudah ada
        $exists = DB::table('kategori_pendapatan')
            ->where('nama_kategori', 'Penjualan Kasir')
            ->exists();

        if (!$exists) {
            DB::table('kategori_pendapatan')->insert([
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Penjualan Kasir',
                'id_manajer_input' => null,
                'id_manajer_update' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
