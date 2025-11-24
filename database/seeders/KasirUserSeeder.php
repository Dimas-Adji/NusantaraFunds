<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KasirUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        User::updateOrCreate(
            ['username' => 'kasir.outlet'],
            [
                'id_user' => 'KSR001',
                'nama_depan' => 'Sari',
                'nama_belakang' => 'Prameswari',
                'no_hp' => '083367889900',
                'email' => 'kasir@nusantarafunds.test',
                'password' => Hash::make('Kasir123!'),
                'role' => User::ROLE_KASIR,
                'status_verifikasi' => User::STATUS_APPROVED,
                'alamat' => 'Jl. Asia Afrika No. 5, Bandung',
                'tanggal_daftar' => $now->copy()->subDays(3),
                'tanggal_verifikasi' => $now,
                'id_admin_verifikasi' => 'ADM001',
                'remember_token' => Str::random(20),
                'token_expiry' => null,
                'is_deleted' => false,
            ]
        );
    }
}
