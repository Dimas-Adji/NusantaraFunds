<?php

namespace Database\Seeders;

use App\Models\KategoriPengeluaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriPengeluaranSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pembelian Bahan Baku',
            'Operasional Harian',
            'Gaji Karyawan',
            'Listrik dan Air',
            'Perawatan Peralatan',
            'Marketing dan Promosi',
            'Transportasi',
            'Lain-lain',
        ];

        foreach ($categories as $name) {
            KategoriPengeluaran::firstOrCreate(
                ['nama_kategori' => $name],
                ['id_kategori' => (string) Str::uuid()]
            );
        }
    }
}
