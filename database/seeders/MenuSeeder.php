<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'KAT001' => 'Makanan Utama',
            'KAT002' => 'Makanan Ringan',
            'KAT003' => 'Minuman',
            'KAT004' => 'Dessert',
            'KAT005' => 'Paket Spesial',
        ];

        foreach ($categories as $id => $name) {
            KategoriMenu::updateOrCreate(
                ['id_kategori' => $id],
                ['nama_kategori' => $name]
            );
        }

        $menuItems = [
            ['id' => 'MEN001', 'nama' => 'Nasi Goreng Special', 'kategori' => 'KAT001', 'harga' => 25000, 'stok' => 50],
            ['id' => 'MEN002', 'nama' => 'Mie Goreng Jawa', 'kategori' => 'KAT001', 'harga' => 22000, 'stok' => 45],
            ['id' => 'MEN003', 'nama' => 'Ayam Bakar Bumbu Rujak', 'kategori' => 'KAT001', 'harga' => 35000, 'stok' => 30],
            ['id' => 'MEN004', 'nama' => 'Rendang Daging', 'kategori' => 'KAT001', 'harga' => 40000, 'stok' => 25],
            ['id' => 'MEN005', 'nama' => 'Soto Ayam', 'kategori' => 'KAT001', 'harga' => 28000, 'stok' => 40],
            ['id' => 'MEN006', 'nama' => 'Gado-gado', 'kategori' => 'KAT001', 'harga' => 23000, 'stok' => 35],
            ['id' => 'MEN007', 'nama' => 'Pecel Lele', 'kategori' => 'KAT001', 'harga' => 30000, 'stok' => 30],
            ['id' => 'MEN008', 'nama' => 'Bebek Goreng', 'kategori' => 'KAT001', 'harga' => 38000, 'stok' => 20],

            ['id' => 'MEN009', 'nama' => 'Lumpia Semarang', 'kategori' => 'KAT002', 'harga' => 15000, 'stok' => 60],
            ['id' => 'MEN010', 'nama' => 'Pastel', 'kategori' => 'KAT002', 'harga' => 10000, 'stok' => 70],
            ['id' => 'MEN011', 'nama' => 'Risoles', 'kategori' => 'KAT002', 'harga' => 12000, 'stok' => 65],
            ['id' => 'MEN012', 'nama' => 'Tahu Isi', 'kategori' => 'KAT002', 'harga' => 8000, 'stok' => 80],
            ['id' => 'MEN013', 'nama' => 'Tempe Mendoan', 'kategori' => 'KAT002', 'harga' => 10000, 'stok' => 75],
            ['id' => 'MEN014', 'nama' => 'Bakwan Jagung', 'kategori' => 'KAT002', 'harga' => 12000, 'stok' => 70],

            ['id' => 'MEN015', 'nama' => 'Es Teh Manis', 'kategori' => 'KAT003', 'harga' => 5000, 'stok' => 100],
            ['id' => 'MEN016', 'nama' => 'Es Jeruk', 'kategori' => 'KAT003', 'harga' => 8000, 'stok' => 90],
            ['id' => 'MEN017', 'nama' => 'Es Campur', 'kategori' => 'KAT003', 'harga' => 12000, 'stok' => 80],
            ['id' => 'MEN018', 'nama' => 'Es Cendol', 'kategori' => 'KAT003', 'harga' => 10000, 'stok' => 85],
            ['id' => 'MEN019', 'nama' => 'Wedang Jahe', 'kategori' => 'KAT003', 'harga' => 8000, 'stok' => 70],
            ['id' => 'MEN020', 'nama' => 'Bajigur', 'kategori' => 'KAT003', 'harga' => 10000, 'stok' => 65],
            ['id' => 'MEN021', 'nama' => 'Kopi Tubruk', 'kategori' => 'KAT003', 'harga' => 7000, 'stok' => 95],

            ['id' => 'MEN022', 'nama' => 'Klepon', 'kategori' => 'KAT004', 'harga' => 8000, 'stok' => 60],
            ['id' => 'MEN023', 'nama' => 'Lapis Legit', 'kategori' => 'KAT004', 'harga' => 15000, 'stok' => 40],
            ['id' => 'MEN024', 'nama' => 'Dadar Gulung', 'kategori' => 'KAT004', 'harga' => 10000, 'stok' => 50],
            ['id' => 'MEN025', 'nama' => 'Bika Ambon', 'kategori' => 'KAT004', 'harga' => 18000, 'stok' => 22],
            ['id' => 'MEN026', 'nama' => 'Es Pisang Ijo', 'kategori' => 'KAT004', 'harga' => 12000, 'stok' => 45],

            ['id' => 'MEN027', 'nama' => 'Paket Nasi Goreng + Es Teh', 'kategori' => 'KAT005', 'harga' => 28000, 'stok' => 50],
            ['id' => 'MEN028', 'nama' => 'Paket Ayam Bakar + Nasi + Es Jeruk', 'kategori' => 'KAT005', 'harga' => 40000, 'stok' => 40],
            ['id' => 'MEN029', 'nama' => 'Paket Bebek Goreng + Nasi + Es Teh', 'kategori' => 'KAT005', 'harga' => 45000, 'stok' => 35],
            ['id' => 'MEN030', 'nama' => 'Paket Soto Ayam + Es Jeruk + Pastel', 'kategori' => 'KAT005', 'harga' => 35000, 'stok' => 45],
        ];

        foreach ($menuItems as $item) {
            Menu::updateOrCreate(
                ['id_menu' => $item['id']],
                [
                    'nama_menu' => $item['nama'],
                    'id_kategori' => $item['kategori'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'is_deleted' => 0,
                ]
            );
        }
    }
}
