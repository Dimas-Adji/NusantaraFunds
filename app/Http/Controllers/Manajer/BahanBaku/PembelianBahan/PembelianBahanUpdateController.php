<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\PembelianBahan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembelianBahanUpdateController extends Controller
{
    public function __invoke(Request $request, PembelianBahan $pembelian): RedirectResponse
    {
        $data = $request->validate([
            'keterangan' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $pembelian->keterangan = $data['keterangan'] ?? null;

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');

            if ($file->isValid()) {
                if ($pembelian->foto_bukti && Storage::disk('public')->exists('pembelian_bahan/' . $pembelian->foto_bukti)) {
                    Storage::disk('public')->delete('pembelian_bahan/' . $pembelian->foto_bukti);
                }

                $filename = 'pembelian_bahan_' . now()->format('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('pembelian_bahan', $filename, 'public');
                $pembelian->foto_bukti = $filename;
            }
        }

        $pembelian->id_manajer_update = $user?->id_user;
        $pembelian->save();

        return redirect()
            ->route('manajer.pembelian-bahan.show', $pembelian)
            ->with('success', 'Keterangan pembelian berhasil diperbarui.');
    }
}
