<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class KategoriMenuSeeder extends Seeder
{
    public function run(): void
    {
        // Get user IDs for manajer_input
        $users = DB::table('user')->where('role', 'manajer')->pluck('id_user')->toArray();
        
        if (empty($users)) {
            $this->command->warn('No manager users found. Using null for manajer_input.');
            $users = [null];
        }

        $userId = $users[array_rand($users)];

        $categories = [
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Makanan Utama',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Makanan Pendamping',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Minuman Dingin',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Minuman Panas',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Jus & Smoothie',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Dessert',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Appetizer',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Soup',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Seafood',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Ayam & Daging',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Vegetarian',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
            [
                'id_kategori' => Str::uuid(),
                'nama_kategori' => 'Khas Nusantara',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
            ],
        ];

        DB::table('kategori_menu')->insert($categories);

        $this->command->info('Kategori Menu seeder completed successfully!');
        $this->command->info('Generated 12 kategori menu records');
    }
}
