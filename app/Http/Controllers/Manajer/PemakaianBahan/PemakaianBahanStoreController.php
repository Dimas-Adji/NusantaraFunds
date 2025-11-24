<?php

namespace App\Http\Controllers\Manajer\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\PenggunaanBahan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PemakaianBahanStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_pemakaian' => ['required', 'date'],
            'global_keterangan' => ['nullable', 'string'],
            'bahan_id' => ['array'],
            'bahan_id.*' => ['nullable', 'string'],
            'jumlah' => ['array'],
            'jumlah.*' => ['nullable', 'numeric', 'min:0.01'],
            'keterangan' => ['array'],
            'keterangan.*' => ['nullable', 'string'],
        ]);

        $tanggalPemakaian = $data['tanggal_pemakaian'];
        $bahanIds = $data['bahan_id'] ?? [];
        $jumlahList = $data['jumlah'] ?? [];
        $keteranganList = $data['keterangan'] ?? [];
        $globalKeterangan = $data['global_keterangan'] ?? null;

        $itemCount = count($bahanIds);

        $hasValidRow = false;

        for ($i = 0; $i < $itemCount; $i++) {
            $idBahan = $bahanIds[$i] ?? null;
            $jumlah = $jumlahList[$i] ?? null;

            if ($idBahan && $jumlah !== null && $jumlah !== '') {
                $hasValidRow = true;
                break;
            }
        }

        if (!$hasValidRow) {
            return back()
                ->withInput()
                ->with('error', 'Mohon isi minimal satu baris pemakaian dengan bahan dan jumlah.');
        }

        $user = $request->user();
        $groupId = (string) Str::uuid();

        DB::transaction(function () use (
            $tanggalPemakaian,
            $bahanIds,
            $jumlahList,
            $keteranganList,
            $globalKeterangan,
            $user,
            $itemCount,
            $groupId
        ) {
            $tanggal = Carbon::parse($tanggalPemakaian);

            for ($i = 0; $i < $itemCount; $i++) {
                $idBahan = $bahanIds[$i] ?? null;
                $jumlah = $jumlahList[$i] ?? null;

                if (!$idBahan || $jumlah === null || $jumlah === '') {
                    continue;
                }

                $jumlahValue = (float) $jumlah;

                if ($jumlahValue <= 0) {
                    continue;
                }

                $pemakaian = new PenggunaanBahan();
                $pemakaian->id_penggunaan = (string) Str::uuid();
                $pemakaian->id_transaksi_pemakaian = $groupId;
                $pemakaian->id_bahan = $idBahan;
                $pemakaian->tanggal = $tanggal;
                $pemakaian->jumlah_digunakan = $jumlahValue;
                $pemakaian->keterangan = $keteranganList[$i] ?? $globalKeterangan;
                $pemakaian->tanggal_terjadi = $tanggal;
                $pemakaian->id_manajer_input = $user?->id_user;

                $pemakaian->save();
            }
        });

        return redirect()
            ->route('manajer.pemakaian-bahan')
            ->with('pemakaian_bahan_added', true);
    }
}
