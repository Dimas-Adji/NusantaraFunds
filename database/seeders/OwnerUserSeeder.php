<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OwnerUserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        User::updateOrCreate(
            ['username' => 'owner.pusat'],
            [
                'id_user' => 'OWN001',
                'nama_depan' => 'Nadia',
                'nama_belakang' => 'Pradana',
                'no_hp' => '081356789012',
                'email' => 'owner@nusantarafunds.test',
                'password' => Hash::make('Owner123!'),
                'role' => User::ROLE_OWNER,
                'status_verifikasi' => User::STATUS_APPROVED,
                'alamat' => 'Jl. Merdeka No. 22, Bandung',
                'tanggal_daftar' => $now->copy()->subDay(),
                'tanggal_verifikasi' => $now,
                'id_admin_verifikasi' => 'ADM001',
                'remember_token' => Str::random(20),
                'token_expiry' => null,
                'is_deleted' => false,
            ]
        );
    }
}
