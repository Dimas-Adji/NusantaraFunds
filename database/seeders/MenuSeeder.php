<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Get user IDs for manajer_input
        $users = DB::table('user')->where('role', 'manajer')->pluck('id_user')->toArray();
        
        if (empty($users)) {
            $this->command->warn('No manager users found. Using null for manajer_input.');
            $users = [null];
        }

        // Get category IDs
        $categories = DB::table('kategori_menu')->pluck('id_kategori')->toArray();
        
        if (empty($categories)) {
            $this->command->warn('No menu categories found. Please run KategoriMenuSeeder first.');
            return;
        }

        $menuNames = [
            'Nasi Goreng Spesial', 'Nasi Goreng Seafood', 'Nasi Goreng Ayam', 'Nasi Goreng Kambing',
            'Mie Goreng Jawa', 'Mie Goreng Seafood', 'Mie Goreng Ayam', 'Kwetiau Goreng',
            'Bihun Goreng', 'Cap Cay Goreng', 'Fuyunghai', 'Ayam Bakar Madura',
            'Ayam Goreng Krispi', 'Ayam Penyet', 'Ayam Rica-Rica', 'Ayam Geprek',
            'Sate Ayam', 'Sate Kambing', 'Sate Lilit', 'Sate Padang',
            'Gado-Gado', 'Pecel Ayam', 'Pecel Lele', 'Lotek',
            'Soto Ayam', 'Soto Betawi', 'Soto Madura', 'Soto Mie',
            'Bakso Urat', 'Bakso Tenis', 'Bakso Malang', 'Bakso Super',
            'Mie Ayam', 'Mie Yamin', 'Mie Aceh', 'Mie Kocok',
            'Rawon', 'Lontong Balap', 'Tahu Campur', 'Soto Lamongan',
            'Rendang Padang', 'Gulai Kambing', 'Opor Ayam', 'Kare Ayam',
            'Sayur Lodeh', 'Sayur Asem', 'Sayur Bobor', 'Sayur Bening',
            'Ikan Bakar', 'Ikan Goreng', 'Udang Goreng Tepung', 'Cumi Goreng',
            'Kepiting Saus Tiram', 'Kerang Saos Padang', 'Udang Asam Manis', 'Cumi Cah',
            'Es Teh Manis', 'Es Teh Tawar', 'Es Jeruk', 'Es Lemon',
            'Jus Alpukat', 'Jus Mangga', 'Jus Jambu', 'Jus Wortel',
            'Es Campur', 'Es Buah', 'Es Krim', 'Pancake Durian',
            'Kopi Hitam', 'Kopi Susu', 'Cappuccino', 'Latte',
            'Teh Tarik', 'Teh Botol', 'Fanta', 'Coca Cola'
        ];

        $descriptions = [
            'Menu favorit dengan bumbu rahasia',
            'Dibuat dari bahan pilihan terbaik',
            'Rasa otentik khas nusantara',
            'Disajikan dengan garnish spesial',
            'Menu andalan restoran kami',
            'Dihidangkan hangat dan segar',
            'Kombinasi sempurna rempah-rempah',
            'Dibuat oleh chef berpengalaman',
            'Menu sehat dan bergizi',
            'Cita rasa yang memukau lidah'
        ];

        // Generate 60 records
        for ($i = 0; $i < 60; $i++) {
            $date = Carbon::now()->subDays(rand(0, 120));
            $menuName = $menuNames[array_rand($menuNames)];
            $categoryId = $categories[array_rand($categories)];
            $description = $descriptions[array_rand($descriptions)];
            $userId = $users[array_rand($users)];
            
            // Random price between 5,000 and 150,000
            $price = rand(5000, 150000);
            
            // Random stock between 0 and 100
            $stock = rand(0, 100);

            DB::table('menu')->insert([
                'id_menu' => Str::uuid(),
                'nama_menu' => $menuName,
                'id_kategori' => $categoryId,
                'harga' => $price,
                'stok' => $stock,
                'deskripsi' => $description,
                'foto_menu' => 'menu-' . strtolower(str_replace(' ', '-', $menuName)) . '.jpg',
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
                'is_deleted' => 0,
            ]);
        }

        $this->command->info('Menu seeder completed successfully!');
        $this->command->info('Generated 60 menu records');
    }
}
