<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $jabatans = [
            ['id_jabatan' => 'JBT001', 'nama_jabatan' => 'General Manager', 'gaji_pokok_dasar' => 15000000, 'tunjangan_dasar' => 5000000, 'periode_kenaikan_bulan' => 12, 'persentase_kenaikan' => 10],
            ['id_jabatan' => 'JBT002', 'nama_jabatan' => 'Assistant Manager', 'gaji_pokok_dasar' => 12000000, 'tunjangan_dasar' => 3000000, 'periode_kenaikan_bulan' => 12, 'persentase_kenaikan' => 8],
            ['id_jabatan' => 'JBT003', 'nama_jabatan' => 'Supervisor', 'gaji_pokok_dasar' => 8000000, 'tunjangan_dasar' => 2000000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 7],
            ['id_jabatan' => 'JBT004', 'nama_jabatan' => 'Head Chef', 'gaji_pokok_dasar' => 10000000, 'tunjangan_dasar' => 2500000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 8],
            ['id_jabatan' => 'JBT005', 'nama_jabatan' => 'Chef', 'gaji_pokok_dasar' => 7000000, 'tunjangan_dasar' => 1500000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 6],
            ['id_jabatan' => 'JBT006', 'nama_jabatan' => 'Cook', 'gaji_pokok_dasar' => 5000000, 'tunjangan_dasar' => 1000000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 5],
            ['id_jabatan' => 'JBT007', 'nama_jabatan' => 'Kitchen Helper', 'gaji_pokok_dasar' => 3500000, 'tunjangan_dasar' => 500000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 5],
            ['id_jabatan' => 'JBT008', 'nama_jabatan' => 'Cashier', 'gaji_pokok_dasar' => 4500000, 'tunjangan_dasar' => 800000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 5],
            ['id_jabatan' => 'JBT009', 'nama_jabatan' => 'Waiter/Waitress', 'gaji_pokok_dasar' => 4000000, 'tunjangan_dasar' => 600000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 4],
            ['id_jabatan' => 'JBT010', 'nama_jabatan' => 'Barista', 'gaji_pokok_dasar' => 4200000, 'tunjangan_dasar' => 700000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 4],
            ['id_jabatan' => 'JBT011', 'nama_jabatan' => 'Cleaning Service', 'gaji_pokok_dasar' => 3000000, 'tunjangan_dasar' => 400000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 3],
            ['id_jabatan' => 'JBT012', 'nama_jabatan' => 'Security', 'gaji_pokok_dasar' => 3500000, 'tunjangan_dasar' => 500000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 4],
            ['id_jabatan' => 'JBT013', 'nama_jabatan' => 'Accounting', 'gaji_pokok_dasar' => 6000000, 'tunjangan_dasar' => 1500000, 'periode_kenaikan_bulan' => 12, 'persentase_kenaikan' => 7],
            ['id_jabatan' => 'JBT014', 'nama_jabatan' => 'Marketing', 'gaji_pokok_dasar' => 5500000, 'tunjangan_dasar' => 1200000, 'periode_kenaikan_bulan' => 12, 'persentase_kenaikan' => 6],
            ['id_jabatan' => 'JBT015', 'nama_jabatan' => 'Admin', 'gaji_pokok_dasar' => 4000000, 'tunjangan_dasar' => 800000, 'periode_kenaikan_bulan' => 6, 'persentase_kenaikan' => 5],
        ];

        $manajer = DB::table('user')->where('role', 'manajer')->first();
        $manajerId = $manajer ? $manajer->id_user : 'MNJ001';

        foreach ($jabatans as $jabatan) {
            DB::table('jabatan')->insert(array_merge($jabatan, [
                'id_manajer_input' => $manajerId,
                'id_manajer_update' => $manajerId,
            ]));
        }
    }
}
