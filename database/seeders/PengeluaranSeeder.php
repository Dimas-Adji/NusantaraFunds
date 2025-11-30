<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PengeluaranSeeder extends Seeder
{
    public function run(): void
    {
        // Get category IDs
        $categories = DB::table('kategori_pengeluaran')->pluck('id_kategori')->toArray();
        
        if (empty($categories)) {
            $this->command->warn('No expense categories found. Please run KategoriPengeluaranSeeder first.');
            return;
        }

        // Get user IDs for manajer_input
        $users = DB::table('user')->where('role', 'manajer')->pluck('id_user')->toArray();
        
        if (empty($users)) {
            $this->command->warn('No manager users found. Using null for manajer_input.');
            $users = [null];
        }

        $expenseNames = [
            'Gaji Bulanan', 'Bonus Karyawan', 'THR', 'BPJS Kesehatan', 'BPJS Ketenagakerjaan',
            'Sewa Kantor', 'Sewa Gudang', 'Maintenance Gedung', 'Pajak Properti',
            'Listrik', 'Air PDAM', 'Internet', 'Telepon', 'Gas',
            'Bahan Baku A', 'Bahan Baku B', 'Packaging', 'Label', 'Kemasan',
            'Iklan Facebook', 'Iklan Google', 'Promosi Event', 'Sponsorship', 'Marketing Tools',
            'Bensin Operasional', 'Transportasi Barang', 'Ongkir Kirim', 'Parkir', 'Tol',
            'Pajak PPH 21', 'Pajak PPN', 'Pajak PBB', 'Pajak Kendaraan', 'Pajak Lainnya',
            'Asuransi Kesehatan', 'Asuransi Properti', 'Asuransi Kendaraan',
            'Service AC', 'Service Komputer', 'Perbaikan Kantor', 'Pembersihan',
            'Kertas', 'Pulpen', 'Printer', 'Tinta Printer', 'Alat Tulis Lainnya',
            'Admin Bank', 'Biaya Transfer', 'Fee Merchant', 'Bunga Pinjaman',
            'Training Karyawan', 'Seminar', 'Workshop', 'Sertifikasi',
            'Riset Produk', 'Development Software', 'Analisis Pasar', 'Prototype',
            'Konsumsi', 'Entertainment Client', 'Team Building', 'Arisan', 'Lain-lain'
        ];

        $descriptions = [
            'Pengeluaran rutin bulanan',
            'Biaya operasional harian',
            'Investasi untuk pengembangan',
            'Biaya tak terduga',
            'Pemeliharaan fasilitas',
            'Pembayaran tagihan',
            'Biaya promosi',
            'Pengeluaran karyawan',
            'Biaya administrasi',
            'Lain-lain pengeluaran'
        ];

        // Generate 60 records over the last 3 months
        for ($i = 0; $i < 60; $i++) {
            $date = Carbon::now()->subDays(rand(0, 90));
            $categoryId = $categories[array_rand($categories)];
            $expenseName = $expenseNames[array_rand($expenseNames)];
            $description = $descriptions[array_rand($descriptions)];
            $userId = $users[array_rand($users)];
            
            // Random amount between 25,000 and 15,000,000
            $amount = rand(25000, 15000000);

            DB::table('pengeluaran')->insert([
                'id_pengeluaran' => Str::uuid(),
                'id_kategori' => $categoryId,
                'nama_pengeluaran' => $expenseName,
                'jumlah' => $amount,
                'keterangan' => $description . ' - ' . $expenseName,
                'tanggal' => $date->format('Y-m-d'),
                'tanggal_terjadi' => $date->format('Y-m-d H:i:s'),
                'id_manajer_input' => $userId,
                'id_manajer_update' => $userId,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
    }
}
