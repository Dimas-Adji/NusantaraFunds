<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BahanBakuUpdateController extends Controller
{
    public function __invoke(Request $request, BahanBaku $bahan): RedirectResponse
    {
        $data = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        $bahan->nama_bahan = $data['nama_bahan'];
        $bahan->satuan = $data['satuan'];
        $bahan->keterangan = $data['keterangan'] ?? null;
        $bahan->id_manajer_update = $user?->id_user;
        $bahan->save();

        return redirect()
            ->route('manajer.bahan-baku')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }
}
