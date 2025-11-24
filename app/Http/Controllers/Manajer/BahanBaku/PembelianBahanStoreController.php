<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\PembelianBahan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PembelianBahanStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_pembelian' => ['required', 'date'],
            'global_keterangan' => ['nullable', 'string'],
            'bahan_id' => ['array'],
            'bahan_id.*' => ['nullable', 'string'],
            'jumlah' => ['array'],
            'jumlah.*' => ['nullable', 'numeric', 'min:0.01'],
            'harga_satuan' => ['array'],
            'harga_satuan.*' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['array'],
            'keterangan.*' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $tanggalPembelian = $data['tanggal_pembelian'];
        $bahanIds = $data['bahan_id'] ?? [];
        $jumlahList = $data['jumlah'] ?? [];
        $hargaList = $data['harga_satuan'] ?? [];
        $keteranganList = $data['keterangan'] ?? [];
        $globalKeterangan = $data['global_keterangan'] ?? null;

        $itemCount = count($bahanIds);

        $hasValidRow = false;

        for ($i = 0; $i < $itemCount; $i++) {
            $idBahan = $bahanIds[$i] ?? null;
            $jumlah = $jumlahList[$i] ?? null;
            $harga = $hargaList[$i] ?? null;

            if ($idBahan && $jumlah !== null && $jumlah !== '' && $harga !== null && $harga !== '') {
                $hasValidRow = true;
                break;
            }
        }

        if (!$hasValidRow) {
            return back()
                ->withInput()
                ->with('error', 'Mohon isi minimal satu baris pembelian dengan bahan, jumlah, dan harga.');
        }

        $user = $request->user();
        $storedFotoBukti = null;

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');

            if ($file->isValid()) {
                $filename = 'pembelian_bahan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
                $file->storeAs('pembelian_bahan', $filename, 'public');
                $storedFotoBukti = $filename;
            }
        }

        DB::transaction(function () use (
            $tanggalPembelian,
            $bahanIds,
            $jumlahList,
            $hargaList,
            $keteranganList,
            $globalKeterangan,
            $storedFotoBukti,
            $user,
            $itemCount
        ) {
            $tanggal = Carbon::parse($tanggalPembelian);

            for ($i = 0; $i < $itemCount; $i++) {
                $idBahan = $bahanIds[$i] ?? null;
                $jumlah = $jumlahList[$i] ?? null;
                $harga = $hargaList[$i] ?? null;

                if (!$idBahan || $jumlah === null || $jumlah === '' || $harga === null || $harga === '') {
                    continue;
                }

                $jumlahValue = (float) $jumlah;
                $hargaValue = (float) $harga;

                if ($jumlahValue <= 0 || $hargaValue < 0) {
                    continue;
                }

                $pembelian = new PembelianBahan();
                $pembelian->id_pembelian = (string) Str::uuid();
                $pembelian->id_bahan = $idBahan;
                $pembelian->tanggal_pembelian = $tanggal;
                $pembelian->jumlah = $jumlahValue;
                $pembelian->harga_satuan = $hargaValue;
                $pembelian->total_harga = $jumlahValue * $hargaValue;
                $pembelian->keterangan = $keteranganList[$i] ?? $globalKeterangan;
                $pembelian->foto_bukti = $storedFotoBukti;
                $pembelian->tanggal_terjadi = $tanggal;
                $pembelian->id_manajer_input = $user?->id_user;

                $pembelian->save();
            }
        });

        return redirect()
            ->route('manajer.pembelian-bahan')
            ->with('success', 'Pembelian bahan baku berhasil disimpan.');
    }
}
