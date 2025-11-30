<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ShiftKaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            ['id_shift' => 'SFT001', 'nama_shift' => 'Pagi', 'hari' => 'Senin', 'jam_masuk' => '07:00:00', 'jam_keluar' => '15:00:00', 'keterangan_shift' => 'Shift pagi hari'],
            ['id_shift' => 'SFT002', 'nama_shift' => 'Pagi', 'hari' => 'Selasa', 'jam_masuk' => '07:00:00', 'jam_keluar' => '15:00:00', 'keterangan_shift' => 'Shift pagi hari'],
            ['id_shift' => 'SFT003', 'nama_shift' => 'Pagi', 'hari' => 'Rabu', 'jam_masuk' => '07:00:00', 'jam_keluar' => '15:00:00', 'keterangan_shift' => 'Shift pagi hari'],
            ['id_shift' => 'SFT004', 'nama_shift' => 'Pagi', 'hari' => 'Kamis', 'jam_masuk' => '07:00:00', 'jam_keluar' => '15:00:00', 'keterangan_shift' => 'Shift pagi hari'],
            ['id_shift' => 'SFT005', 'nama_shift' => 'Pagi', 'hari' => 'Jumat', 'jam_masuk' => '07:00:00', 'jam_keluar' => '15:00:00', 'keterangan_shift' => 'Shift pagi hari'],
            ['id_shift' => 'SFT006', 'nama_shift' => 'Pagi', 'hari' => 'Sabtu', 'jam_masuk' => '07:00:00', 'jam_keluar' => '15:00:00', 'keterangan_shift' => 'Shift pagi hari'],
            ['id_shift' => 'SFT007', 'nama_shift' => 'Pagi', 'hari' => 'Minggu', 'jam_masuk' => '07:00:00', 'jam_keluar' => '15:00:00', 'keterangan_shift' => 'Shift pagi hari'],
            
            ['id_shift' => 'SFT008', 'nama_shift' => 'Siang', 'hari' => 'Senin', 'jam_masuk' => '15:00:00', 'jam_keluar' => '23:00:00', 'keterangan_shift' => 'Shift siang hari'],
            ['id_shift' => 'SFT009', 'nama_shift' => 'Siang', 'hari' => 'Selasa', 'jam_masuk' => '15:00:00', 'jam_keluar' => '23:00:00', 'keterangan_shift' => 'Shift siang hari'],
            ['id_shift' => 'SFT010', 'nama_shift' => 'Siang', 'hari' => 'Rabu', 'jam_masuk' => '15:00:00', 'jam_keluar' => '23:00:00', 'keterangan_shift' => 'Shift siang hari'],
            ['id_shift' => 'SFT011', 'nama_shift' => 'Siang', 'hari' => 'Kamis', 'jam_masuk' => '15:00:00', 'jam_keluar' => '23:00:00', 'keterangan_shift' => 'Shift siang hari'],
            ['id_shift' => 'SFT012', 'nama_shift' => 'Siang', 'hari' => 'Jumat', 'jam_masuk' => '15:00:00', 'jam_keluar' => '23:00:00', 'keterangan_shift' => 'Shift siang hari'],
            ['id_shift' => 'SFT013', 'nama_shift' => 'Siang', 'hari' => 'Sabtu', 'jam_masuk' => '15:00:00', 'jam_keluar' => '23:00:00', 'keterangan_shift' => 'Shift siang hari'],
            ['id_shift' => 'SFT014', 'nama_shift' => 'Siang', 'hari' => 'Minggu', 'jam_masuk' => '15:00:00', 'jam_keluar' => '23:00:00', 'keterangan_shift' => 'Shift siang hari'],
            
            ['id_shift' => 'SFT015', 'nama_shift' => 'Malam', 'hari' => 'Senin', 'jam_masuk' => '23:00:00', 'jam_keluar' => '07:00:00', 'keterangan_shift' => 'Shift malam hari'],
            ['id_shift' => 'SFT016', 'nama_shift' => 'Malam', 'hari' => 'Selasa', 'jam_masuk' => '23:00:00', 'jam_keluar' => '07:00:00', 'keterangan_shift' => 'Shift malam hari'],
            ['id_shift' => 'SFT017', 'nama_shift' => 'Malam', 'hari' => 'Rabu', 'jam_masuk' => '23:00:00', 'jam_keluar' => '07:00:00', 'keterangan_shift' => 'Shift malam hari'],
            ['id_shift' => 'SFT018', 'nama_shift' => 'Malam', 'hari' => 'Kamis', 'jam_masuk' => '23:00:00', 'jam_keluar' => '07:00:00', 'keterangan_shift' => 'Shift malam hari'],
            ['id_shift' => 'SFT019', 'nama_shift' => 'Malam', 'hari' => 'Jumat', 'jam_masuk' => '23:00:00', 'jam_keluar' => '07:00:00', 'keterangan_shift' => 'Shift malam hari'],
            ['id_shift' => 'SFT020', 'nama_shift' => 'Malam', 'hari' => 'Sabtu', 'jam_masuk' => '23:00:00', 'jam_keluar' => '07:00:00', 'keterangan_shift' => 'Shift malam hari'],
            ['id_shift' => 'SFT021', 'nama_shift' => 'Malam', 'hari' => 'Minggu', 'jam_masuk' => '23:00:00', 'jam_keluar' => '07:00:00', 'keterangan_shift' => 'Shift malam hari'],
        ];

        $manajer = DB::table('user')->where('role', 'manajer')->first();
        $manajerId = $manajer ? $manajer->id_user : 'MNJ001';

        foreach ($shifts as $shift) {
            DB::table('shift_karyawan')->insert(array_merge($shift, [
                'tanggal_terjadi' => Carbon::now(),
                'id_manajer_input' => $manajerId,
                'id_manajer_update' => $manajerId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]));
        }
    }
}
