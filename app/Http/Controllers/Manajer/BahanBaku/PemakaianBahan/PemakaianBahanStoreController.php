<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PenggunaanBahan;
use App\Models\StokLog;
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
        $insufficientStock = [];

        // Pre-check stok availability
        for ($i = 0; $i < $itemCount; $i++) {
            $idBahan = $bahanIds[$i] ?? null;
            $jumlah = $jumlahList[$i] ?? null;

            if ($idBahan && $jumlah !== null && $jumlah !== '') {
                $hasValidRow = true;
                
                $bahan = BahanBaku::find($idBahan);
                if ($bahan && $bahan->stok < (float) $jumlah) {
                    $insufficientStock[] = [
                        'nama' => $bahan->nama_bahan,
                        'tersedia' => $bahan->stok,
                        'dibutuhkan' => (float) $jumlah
                    ];
                }
            }
        }

        if (!$hasValidRow) {
            return back()
                ->withInput()
                ->with('error', 'Mohon isi minimal satu baris pemakaian dengan bahan dan jumlah.');
        }

        if (!empty($insufficientStock)) {
            $errorMessage = 'Stok tidak mencukupi untuk beberapa bahan:<br>';
            foreach ($insufficientStock as $stock) {
                $errorMessage .= "- {$stock['nama']}: tersedia {$stock['tersedia']}, dibutuhkan {$stock['dibutuhkan']}<br>";
            }
            return back()
                ->withInput()
                ->with('error', $errorMessage);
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

                // Get bahan and check stock again (double check in transaction)
                $bahan = BahanBaku::lockForUpdate()->find($idBahan);
                if (!$bahan || $bahan->stok < $jumlahValue) {
                    $namaBahan = $bahan ? $bahan->nama_bahan : 'bahan ini';
                    throw new \Exception("Stok tidak mencukupi untuk {$namaBahan}");
                }

                $stokSebelum = $bahan->stok;

                // 1. Simpan pemakaian
                $pemakaian = new PenggunaanBahan();
                $pemakaian->id_penggunaan = (string) Str::uuid();
                $pemakaian->id_bahan = $idBahan;
                $pemakaian->tanggal = $tanggal;
                $pemakaian->jumlah = $jumlahValue;
                $pemakaian->keterangan = $keteranganList[$i] ?? $globalKeterangan;
                $pemakaian->id_manajer_input = $user?->id_user;
                $pemakaian->group_id = $groupId; // For grouping multiple items in one transaction

                $pemakaian->save();

                // 2. Kurangi stok sistem (Hybrid approach)
                $bahan->decrement('stok', $jumlahValue);
                $bahan->refresh(); // Get updated stock value

                // 3. Log perubahan stok untuk audit trail
                StokLog::create([
                    'id_stok_log' => (string) Str::uuid(),
                    'id_bahan' => $idBahan,
                    'tipe_transaksi' => 'penggunaan',
                    'jumlah_perubahan' => -$jumlahValue,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $bahan->stok,
                    'tanggal_transaksi' => $tanggal,
                    'referensi_id' => $pemakaian->id_penggunaan,
                    'referensi_tipe' => 'penggunaan_bahan',
                    'keterangan' => $keteranganList[$i] ?? $globalKeterangan,
                    'id_user_input' => $user?->id_user,
                ]);
            }
        });

        return redirect()
            ->route('manajer.pemakaian-bahan')
            ->with('success', 'Pemakaian bahan berhasil dicatat dan stok sistem telah diperbarui.')
            ->with('pemakaian_bahan_added', true);
    }
}
