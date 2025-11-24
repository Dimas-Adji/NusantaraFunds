<?php

namespace App\Http\Controllers\Manajer\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\KategoriPengeluaran;
use App\Models\PembelianBahan;
use App\Models\Pengeluaran;
use App\Services\ModalService;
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
        $estimatedTotal = 0.0;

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

            $estimatedTotal += $jumlahValue * $hargaValue;
        }

        if ($estimatedTotal <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Mohon isi minimal satu baris pembelian dengan bahan, jumlah, dan harga yang valid.');
        }

        $ok = ModalService::tambahKeluar(
            'pembelian_bahan',
            $estimatedTotal,
            'Pembelian bahan baku (' . Carbon::parse($tanggalPembelian)->format('d-m-Y') . ')',
            [],
            $user?->id_user,
        );

        if (!$ok) {
            return back()
                ->withInput()
                ->with('error', 'Modal tidak cukup untuk melakukan pembelian bahan baku.');
        }

        $storedFotoBukti = null;
        $groupId = (string) Str::uuid();
        $totalTransaksi = 0;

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
            $itemCount,
            $groupId,
            &$totalTransaksi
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
                $pembelian->id_transaksi_pembelian = $groupId;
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

                BahanBaku::where('id_bahan', $idBahan)->increment('stok', $jumlahValue);

                $totalTransaksi += $pembelian->total_harga;
            }

            if ($totalTransaksi > 0) {
                $kategoriId = KategoriPengeluaran::query()
                    ->where('nama_kategori', 'Pembelian Bahan Baku')
                    ->value('id_kategori');

                if ($kategoriId) {
                    $deskripsiPengeluaran = 'Pembelian bahan baku (' . $tanggal->format('d-m-Y') . ')';

                    $pengeluaran = new Pengeluaran();
                    $pengeluaran->id_pengeluaran = (string) Str::uuid();
                    $pengeluaran->tanggal = $tanggal;
                    $pengeluaran->id_kategori = $kategoriId;
                    $pengeluaran->id_transaksi_pembelian = $groupId;
                    $pengeluaran->nama_pengeluaran = 'Pembelian Bahan Baku';
                    $pengeluaran->keterangan = $deskripsiPengeluaran;
                    $pengeluaran->jumlah = $totalTransaksi;
                    $pengeluaran->foto_bukti = $storedFotoBukti;
                    $pengeluaran->tanggal_terjadi = $tanggal;
                    $pengeluaran->id_manajer_input = $user?->id_user;
                    $pengeluaran->id_manajer_update = null;
                    $pengeluaran->save();
                }
            }
        });

        return redirect()
            ->route('manajer.pembelian-bahan')
            ->with('success', 'Pembelian bahan baku berhasil disimpan.');
    }
}
