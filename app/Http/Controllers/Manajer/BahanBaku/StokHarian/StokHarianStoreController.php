<?php

namespace App\Http\Controllers\Manajer\BahanBaku\StokHarian;

use App\Http\Controllers\Controller;
use App\Models\StokHarian;
use App\Models\StokHarianDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StokHarianStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'stok_akhir' => ['array'],
            'stok_akhir.*' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['array'],
            'catatan.*' => ['nullable', 'string'],
        ]);

        $tanggal = $data['tanggal'];
        $stokAkhirInput = $data['stok_akhir'] ?? [];
        $catatanInput = $data['catatan'] ?? [];

        $hasAnyValue = false;

        foreach ($stokAkhirInput as $value) {
            if ($value !== null && $value !== '') {
                $hasAnyValue = true;
                break;
            }
        }

        if (!$hasAnyValue) {
            return back()
                ->withInput()
                ->with('error', 'Mohon isi minimal satu stok akhir bahan.');
        }

        $user = $request->user();

        DB::transaction(function () use ($tanggal, $data, $stokAkhirInput, $catatanInput, $user) {
            $stokHarian = StokHarian::whereDate('tanggal', $tanggal)->first();

            if (!$stokHarian) {
                $stokHarian = new StokHarian();
                $stokHarian->id_stok_harian = (string) Str::uuid();
                $stokHarian->tanggal = $tanggal;
                $stokHarian->id_manajer_input = $user?->id_user;
            } else {
                $stokHarian->id_manajer_update = $user?->id_user;
            }

            $stokHarian->keterangan = $data['keterangan'] ?? null;
            $stokHarian->save();

            StokHarianDetail::where('id_stok_harian', $stokHarian->id_stok_harian)->delete();

            foreach ($stokAkhirInput as $idBahan => $value) {
                if ($value === null || $value === '') {
                    continue;
                }

                $stokValue = (float) $value;

                if ($stokValue < 0) {
                    continue;
                }

                $detail = new StokHarianDetail();
                $detail->id_detail = (string) Str::uuid();
                $detail->id_stok_harian = $stokHarian->id_stok_harian;
                $detail->id_bahan = $idBahan;
                $detail->stok_awal = 0.00; // Default value
                $detail->stok_masuk = 0.00; // Default value
                $detail->stok_keluar = 0.00; // Default value
                $detail->stok_akhir = $stokValue;
                $detail->catatan = $catatanInput[$idBahan] ?? null;
                $detail->save();
            }
        });

        return redirect()
            ->route('manajer.stok-harian.index');
    }
}
