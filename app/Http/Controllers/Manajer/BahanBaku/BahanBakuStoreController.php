<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BahanBakuStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        $bahan = new BahanBaku();
        $bahan->id_bahan = (string) Str::uuid();
        $bahan->nama_bahan = $data['nama_bahan'];
        $bahan->satuan = $data['satuan'];
        $bahan->stok = 0;
        $bahan->keterangan = $data['keterangan'] ?? null;
        $bahan->id_manajer_input = $user?->id_user;
        $bahan->save();

        return redirect()
            ->route('manajer.bahan-baku')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }
}
