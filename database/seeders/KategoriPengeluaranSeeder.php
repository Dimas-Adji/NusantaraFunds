<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KategoriPengeluaranSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Gaji Karyawan',
            'Sewa Tempat',
            'Listrik & Air',
            'Internet & Telepon',
            'Bahan Baku',
            'Marketing & Promosi',
            'Transportasi',
            'Pajak',
            'Asuransi',
            'Perawatan',
            'Perlengkapan Kantor',
            'Biaya Bank',
            'Training & Development',
            'Riset & Pengembangan',
            'Lainnya'
        ];

        foreach ($categories as $category) {
            DB::table('kategori_pengeluaran')->insert([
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
