<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ManajerUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        User::updateOrCreate(
            ['username' => 'manajer.operasional'],
            [
                'id_user' => 'MGR001',
                'nama_depan' => 'Raka',
                'nama_belakang' => 'Wibowo',
                'no_hp' => '082178889900',
                'email' => 'manajer@nusantarafunds.test',
                'password' => Hash::make('Manajer123!'),
                'role' => User::ROLE_MANAJER,
                'status_verifikasi' => User::STATUS_APPROVED,
                'alamat' => 'Jl. Diponegoro No. 12, Surabaya',
                'tanggal_daftar' => $now->copy()->subDays(2),
                'tanggal_verifikasi' => $now,
                'id_admin_verifikasi' => 'ADM001',
                'remember_token' => Str::random(20),
                'token_expiry' => null,
                'is_deleted' => false,
            ]
        );
    }
}
