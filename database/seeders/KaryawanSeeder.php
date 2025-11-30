<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $firstNames = [
            'Ahmad', 'Siti', 'Budi', 'Dewi', 'Eko', 'Fitri', 'Gunawan', 'Hana', 'Iwan', 'Juli',
            'Krisna', 'Lina', 'Mega', 'Nanda', 'Omar', 'Putri', 'Qori', 'Rina', 'Santi', 'Toni',
            'Umar', 'Vina', 'Wahyu', 'Xena', 'Yoga', 'Zahra', 'Adi', 'Bella', 'Citra', 'Doni',
            'Elsa', 'Fajar', 'Gita', 'Hadi', 'Indra', 'Joko', 'Kiki', 'Luna', 'Maya', 'Nino',
            'Olivia', 'Panji', 'Qori', 'Rizki', 'Siska', 'Teguh', 'Umi', 'Vicky', 'Wulan', 'Yusuf'
        ];

        $lastNames = [
            'Pratama', 'Sari', 'Wijaya', 'Putra', 'Dewi', 'Kusuma', 'Saputra', 'Mulyani', 'Hidayat', 'Permata',
            'Nugroho', 'Sutrisno', 'Fauzi', 'Rahman', 'Hakim', 'Santoso', 'Wibowo', 'Susanto', 'Purnama', 'Kurniawan',
            'Siregar', 'Harahap', 'Simanjuntak', 'Nababan', 'Panggabean', 'Sihombing', 'Marpaung', 'Sitorus', 'Simbolon', 'Rajagukguk'
        ];

        $manajer = DB::table('user')->where('role', 'manajer')->first();
        $manajerId = $manajer ? $manajer->id_user : 'MNJ001';
        
        $jabatans = DB::table('jabatan')->pluck('id_jabatan')->toArray();
        $shifts = DB::table('shift_karyawan')->pluck('id_shift')->toArray();

        $karyawanData = [];
        
        for ($i = 1; $i <= 60; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $nama = $firstName . ' ' . $lastName;
            
            $karyawanData[] = [
                'id_karyawan' => 'KRY' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama' => $nama,
                'no_hp' => '08' . rand(100000000, 999999999),
                'email' => strtolower(str_replace(' ', '', $firstName)) . str_pad($i, 2, '0', STR_PAD_LEFT) . '@example.com',
                'alamat' => 'Jl. ' . $firstName . ' No. ' . rand(1, 100) . ', Jakarta',
                'poto_profile' => null,
                'status_aktif' => rand(0, 1) ? 1 : 0,
                'id_jabatan' => $jabatans[array_rand($jabatans)],
                'id_user' => null,
                'tanggal_bergabung' => Carbon::now()->subDays(rand(30, 1095))->format('Y-m-d'),
                'id_manajer_input' => $manajerId,
                'id_manajer_update' => $manajerId,
                'created_at' => Carbon::now(),
                'update_at' => Carbon::now(),
            ];
        }

        DB::table('karyawan')->insert($karyawanData);

        // Assign random shifts to each karyawan (2-4 shifts per karyawan)
        $karyawanIds = DB::table('karyawan')->pluck('id_karyawan');
        
        foreach ($karyawanIds as $karyawanId) {
            $numShifts = rand(2, 4);
            $selectedShifts = array_rand($shifts, $numShifts);
            
            if (!is_array($selectedShifts)) {
                $selectedShifts = [$selectedShifts];
            }
            
            foreach ($selectedShifts as $shiftIndex) {
                DB::table('karyawan_shift')->insert([
                    'id_karyawan' => $karyawanId,
                    'id_shift' => $shifts[$shiftIndex],
                    'tanggal' => Carbon::now()->addDays(rand(-7, 7))->format('Y-m-d'),
                    'id_manajer_input' => $manajerId,
                    'id_manajer_update' => $manajerId,
                ]);
            }
        }
    }
}
