<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PendapatanSeeder extends Seeder
{
    public function run(): void
    {
        // Get category IDs
        $categories = DB::table('kategori_pendapatan')->pluck('id_kategori')->toArray();
        
        if (empty($categories)) {
            $this->command->warn('No income categories found. Please run KategoriPendapatanSeeder first.');
            return;
        }

        // Get user IDs for manajer_input
        $users = DB::table('user')->where('role', 'manajer')->pluck('id_user')->toArray();
        
        if (empty($users)) {
            $this->command->warn('No manager users found. Using null for manajer_input.');
            $users = [null];
        }

        $sources = [
            'Toko Cabang A', 'Toko Cabang B', 'Toko Cabang C', 'Online Shop', 'Marketplace',
            'Customer Walk-in', 'Corporate Client', 'Project X', 'Investment A', 'Sewa Gedung',
            'Konsultasi', 'Training', 'Workshop', 'Digital Product', 'Affiliate',
            'Endorsement', 'Sponsorship', 'Royalty', 'Lisensi', 'Franchise'
        ];

        $descriptions = [
            'Pendapatan harian dari penjualan',
            'Bonus dari project selesai',
            'Pembayaran dari client',
            'Pendapatan tambahan',
            'Komisi penjualan',
            'Pendapatan investasi',
            'Sewa bulanan',
            'Pendapatan jasa',
            'Pendapatan dari kerjasama',
            'Lain-lain pendapatan'
        ];

        // Generate 60 records over the last 3 months
        for ($i = 0; $i < 60; $i++) {
            $date = Carbon::now()->subDays(rand(0, 90));
            $categoryId = $categories[array_rand($categories)];
            $source = $sources[array_rand($sources)];
            $description = $descriptions[array_rand($descriptions)];
            $userId = $users[array_rand($users)];
            
            // Random amount between 50,000 and 10,000,000
            $amount = rand(50000, 10000000);

            DB::table('pendapatan')->insert([
                'id_pendapatan' => Str::uuid(),
                'id_kategori' => $categoryId,
                'sumber_pendapatan' => $source,
                'jumlah_pendapatan' => $amount,
                'keterangan' => $description . ' - ' . $source,
                'tanggal_pendapatan' => $date->format('Y-m-d'),
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
    }
}
