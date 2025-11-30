<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KategoriPendapatanSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Penjualan Produk',
            'Jasa Layanan',
            'Investasi',
            'Sewa Properti',
            'Komisi',
            'Bunga Bank',
            'Hadiah',
            'Donasi',
            'Penjualan Aset',
            'Lainnya'
        ];

        foreach ($categories as $category) {
            DB::table('kategori_pendapatan')->insert([
                'id_kategori' => Str::uuid(),
                'nama_kategori' => $category,
                'id_manajer_input' => null,
                'id_manajer_update' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
