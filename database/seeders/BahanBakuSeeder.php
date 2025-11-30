<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        // Get user IDs for manajer_input
        $users = DB::table('user')->where('role', 'manajer')->pluck('id_user')->toArray();
        
        if (empty($users)) {
            $this->command->warn('No manager users found. Using null for manajer_input.');
            $users = [null];
        }

        $bahanNames = [
            'Tepung Terigu', 'Gula Pasir', 'Minyak Goreng', 'Telur Ayam', 'Susu Segar',
            'Mentega', 'Keju Cheddar', 'Daging Ayam', 'Daging Sapi', 'Ikan Salmon',
            'Udang', 'Cabe Merah', 'Bawang Merah', 'Bawang Putih', 'Tomat',
            'Kentang', 'Wortel', 'Bayam', 'Kol', 'Sawi',
            'Timun', 'Terong', 'Labu', 'Jagung', 'Kacang Panjang',
            'Daun Bawang', 'Seledri', 'Jahe', 'Kunyit', 'Lengkuas',
            'Serai', 'Daun Salam', 'Daun Jeruk', 'Kemiri', 'Merica',
            'Garam', 'Kecap Manis', 'Saus Tiram', 'Mayonnaise', 'Saus Tomat',
            'Tepung Maizena', 'Santan', 'Pasta', 'Nasi', 'Mie Instant',
            'Roti Tawar', 'Yoghurt', 'Madu', 'Coklat', 'Vanila',
            'Kopi Bubuk', 'Teh Celup', 'Susu Kental Manis', 'Krim Kocok', 'Whipped Cream'
        ];

        $satuan = ['kg', 'liter', 'butir', 'pack', 'botol', 'dus', 'karung', 'box', 'gram', 'ml'];
        $descriptions = [
            'Bahan segar kualitas premium',
            'Distributor terpercaya',
            'Produk import berkualitas',
            'Bahan pokok kitchen',
            'Produk lokal terbaik',
            'Kualitas restaurant grade',
            'Fresh from farm',
            'Organic certified',
            'Premium quality ingredient',
            'Chef recommended'
        ];

        // Generate 60 records
        for ($i = 0; $i < 60; $i++) {
            $date = Carbon::now()->subDays(rand(0, 180));
            $bahanName = $bahanNames[array_rand($bahanNames)];
            $satuanUnit = $satuan[array_rand($satuan)];
            $description = $descriptions[array_rand($descriptions)];
            $userId = $users[array_rand($users)];
            
            // Random stock between 0 and 100 (decimal for kg/liter)
            $stock = rand(0, 10000) / 100; // 0.00 to 100.00

            DB::table('bahan_baku')->insert([
                'id_bahan' => Str::uuid(),
                'nama_bahan' => $bahanName,
                'satuan' => $satuanUnit,
                'stok' => $stock,
                'keterangan' => $description . ' - Stock: ' . $stock . ' ' . $satuanUnit,
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }

        $this->command->info('Bahan Baku seeder completed successfully!');
        $this->command->info('Generated 60 bahan baku records');
    }
}
