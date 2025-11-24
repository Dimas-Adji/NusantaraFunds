<?php

namespace App\Services;

use App\Models\ModalTransaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ModalService
{
    public static function getSaldo(): float
    {
        $row = ModalTransaksi::query()
            ->selectRaw("COALESCE(SUM(CASE WHEN arah = 'masuk' THEN jumlah ELSE -jumlah END), 0) AS saldo")
            ->first();

        return (float) ($row->saldo ?? 0.0);
    }

    public static function tambahMasuk(string $tipe, float $jumlah, ?string $keterangan = null, array $refs = [], ?string $manajerId = null): void
    {
        if ($jumlah <= 0) {
            return;
        }

        ModalTransaksi::create([
            'id' => (string) Str::uuid(),
            'tanggal' => now(),
            'tipe' => $tipe,
            'arah' => 'masuk',
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'id_pengeluaran' => $refs['id_pengeluaran'] ?? null,
            'id_pembelian' => $refs['id_pembelian'] ?? null,
            'id_gaji_bulanan' => $refs['id_gaji_bulanan'] ?? null,
            'id_pembagian_laba' => $refs['id_pembagian_laba'] ?? null,
            'id_manajer_input' => $manajerId,
        ]);
    }

    public static function tambahKeluar(string $tipe, float $jumlah, ?string $keterangan = null, array $refs = [], ?string $manajerId = null): bool
    {
        if ($jumlah <= 0) {
            return true;
        }

        return (bool) DB::transaction(function () use ($tipe, $jumlah, $keterangan, $refs, $manajerId) {
            $saldo = self::getSaldo();

            if ($saldo < $jumlah) {
                return false;
            }

            ModalTransaksi::create([
                'id' => (string) Str::uuid(),
                'tanggal' => now(),
                'tipe' => $tipe,
                'arah' => 'keluar',
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'id_pengeluaran' => $refs['id_pengeluaran'] ?? null,
                'id_pembelian' => $refs['id_pembelian'] ?? null,
                'id_gaji_bulanan' => $refs['id_gaji_bulanan'] ?? null,
                'id_pembagian_laba' => $refs['id_pembagian_laba'] ?? null,
                'id_manajer_input' => $manajerId,
            ]);

            return true;
        });
    }
}
