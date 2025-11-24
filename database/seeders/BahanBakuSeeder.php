<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $managerId = 'MGR001';

        $items = [
            ['id' => 'BHN001', 'nama' => 'Beras Medium', 'satuan' => 'kg', 'stok' => 100, 'ket' => 'Bahan pokok nasi'],
            ['id' => 'BHN002', 'nama' => 'Beras Premium', 'satuan' => 'kg', 'stok' => 80, 'ket' => 'Beras kualitas premium'],
            ['id' => 'BHN003', 'nama' => 'Minyak Goreng Sawit', 'satuan' => 'liter', 'stok' => 60, 'ket' => 'Untuk menggoreng lauk'],
            ['id' => 'BHN004', 'nama' => 'Minyak Goreng Canola', 'satuan' => 'liter', 'stok' => 30, 'ket' => 'Alternatif minyak goreng'],
            ['id' => 'BHN005', 'nama' => 'Gula Pasir', 'satuan' => 'kg', 'stok' => 50, 'ket' => 'Untuk minuman dan masakan'],
            ['id' => 'BHN006', 'nama' => 'Garam Halus', 'satuan' => 'kg', 'stok' => 25, 'ket' => 'Bumbu dasar dapur'],
            ['id' => 'BHN007', 'nama' => 'Tepung Terigu Protein Sedang', 'satuan' => 'kg', 'stok' => 40, 'ket' => 'Untuk gorengan dan adonan'],
            ['id' => 'BHN008', 'nama' => 'Tepung Terigu Protein Tinggi', 'satuan' => 'kg', 'stok' => 35, 'ket' => 'Untuk roti dan mie'],
            ['id' => 'BHN009', 'nama' => 'Telur Ayam Ras', 'satuan' => 'butir', 'stok' => 300, 'ket' => 'Bahan lauk dan adonan'],
            ['id' => 'BHN010', 'nama' => 'Daging Ayam Fillet', 'satuan' => 'kg', 'stok' => 25, 'ket' => 'Untuk menu ayam goreng/bakar'],
            ['id' => 'BHN011', 'nama' => 'Daging Sapi Slice', 'satuan' => 'kg', 'stok' => 20, 'ket' => 'Untuk menu daging sapi'],
            ['id' => 'BHN012', 'nama' => 'Bawang Merah', 'satuan' => 'kg', 'stok' => 30, 'ket' => 'Bumbu dasar'],
            ['id' => 'BHN013', 'nama' => 'Bawang Putih', 'satuan' => 'kg', 'stok' => 30, 'ket' => 'Bumbu dasar'],
            ['id' => 'BHN014', 'nama' => 'Cabai Merah', 'satuan' => 'kg', 'stok' => 20, 'ket' => 'Bahan sambal dan tumisan'],
            ['id' => 'BHN015', 'nama' => 'Cabai Rawit', 'satuan' => 'kg', 'stok' => 15, 'ket' => 'Bahan sambal pedas'],
            ['id' => 'BHN016', 'nama' => 'Tomat Merah', 'satuan' => 'kg', 'stok' => 20, 'ket' => 'Bahan sambal dan sayur'],
            ['id' => 'BHN017', 'nama' => 'Saus Tomat Botol', 'satuan' => 'botol', 'stok' => 40, 'ket' => 'Pelengkap makanan'],
            ['id' => 'BHN018', 'nama' => 'Saus Sambal Botol', 'satuan' => 'botol', 'stok' => 40, 'ket' => 'Pelengkap makanan'],
            ['id' => 'BHN019', 'nama' => 'Kecap Manis', 'satuan' => 'botol', 'stok' => 35, 'ket' => 'Pelengkap dan masakan manis'],
            ['id' => 'BHN020', 'nama' => 'Kecap Asin', 'satuan' => 'botol', 'stok' => 20, 'ket' => 'Bahan tumisan'],
            ['id' => 'BHN021', 'nama' => 'Santan Instan', 'satuan' => 'pcs', 'stok' => 60, 'ket' => 'Untuk gulai dan sayur bersantan'],
            ['id' => 'BHN022', 'nama' => 'Margarin', 'satuan' => 'kg', 'stok' => 15, 'ket' => 'Bahan oles dan tumisan'],
            ['id' => 'BHN023', 'nama' => 'Keju Parut', 'satuan' => 'kg', 'stok' => 10, 'ket' => 'Pelengkap snack dan dessert'],
            ['id' => 'BHN024', 'nama' => 'Susu Kental Manis', 'satuan' => 'kaleng', 'stok' => 30, 'ket' => 'Bahan minuman dan dessert'],
            ['id' => 'BHN025', 'nama' => 'Teh Celup', 'satuan' => 'box', 'stok' => 25, 'ket' => 'Bahan minuman teh'],
            ['id' => 'BHN026', 'nama' => 'Kopi Bubuk', 'satuan' => 'kg', 'stok' => 10, 'ket' => 'Bahan minuman kopi'],
            ['id' => 'BHN027', 'nama' => 'Es Batu Kristal', 'satuan' => 'kg', 'stok' => 50, 'ket' => 'Pelengkap minuman dingin'],
            ['id' => 'BHN028', 'nama' => 'Sirup Rasa Cocopandan', 'satuan' => 'botol', 'stok' => 20, 'ket' => 'Bahan minuman manis'],
            ['id' => 'BHN029', 'nama' => 'Sirup Rasa Jeruk', 'satuan' => 'botol', 'stok' => 20, 'ket' => 'Bahan minuman manis'],
            ['id' => 'BHN030', 'nama' => 'Air Mineral Galon', 'satuan' => 'galon', 'stok' => 15, 'ket' => 'Bahan dasar minuman'],
        ];

        foreach ($items as $item) {
            BahanBaku::updateOrCreate(
                ['id_bahan' => $item['id']],
                [
                    'nama_bahan' => $item['nama'],
                    'satuan' => $item['satuan'],
                    'stok' => $item['stok'],
                    'keterangan' => $item['ket'],
                    'id_manajer_input' => $managerId,
                    'id_manajer_update' => null,
                ]
            );
        }
    }
}
