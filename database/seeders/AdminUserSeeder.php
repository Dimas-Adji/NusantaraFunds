<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        User::updateOrCreate(
            ['username' => 'admin.master'],
            [
                'id_user' => 'ADM001',
                'nama_depan' => 'Super',
                'nama_belakang' => 'Admin',
                'no_hp' => '081234567890',
                'email' => 'admin@nusantarafunds.test',
                'password' => Hash::make('Admin123!'),
                'role' => User::ROLE_ADMIN,
                'status_verifikasi' => User::STATUS_APPROVED,
                'alamat' => 'Menara Nusantara Lt. 10, Jakarta',
                'tanggal_daftar' => $now,
                'tanggal_verifikasi' => $now,
                'id_admin_verifikasi' => 'ADM001',
                'remember_token' => Str::random(20),
                'token_expiry' => null,
                'is_deleted' => false,
            ]
        );
    }
}
