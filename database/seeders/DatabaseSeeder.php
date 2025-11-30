<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Seed categories first
            KategoriPendapatanSeeder::class,
            KategoriPengeluaranSeeder::class,
            KategoriMenuSeeder::class,
            
            // Seed master data
            BahanBakuSeeder::class,
            MenuSeeder::class,
            
            // Seed employee data
            JabatanSeeder::class,
            ShiftKaryawanSeeder::class,
            KaryawanSeeder::class,
            
            // Then seed the transaction data
            PendapatanSeeder::class,
            PengeluaranSeeder::class,
        ]);
    }
}
