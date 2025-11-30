<?php

namespace App\Http\Controllers\Manajer\Laporan\Modal;

use App\Http\Controllers\Controller;
use App\Models\ModalTransaksi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ModalStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $tanggal = Carbon::parse($data['tanggal']);

        $tipe = ModalTransaksi::query()->exists() ? 'topup' : 'setoran_awal';

        $manajer = $request->user();
        $manajerId = $manajer?->id_user;

        $fotoFilename = null;

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $fotoFilename = 'modal_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('modal', $fotoFilename, 'public');
        }

        ModalTransaksi::create([
            'id' => (string) Str::uuid(),
            'tanggal' => $tanggal,
            'tipe' => $tipe,
            'arah' => 'masuk',
            'jumlah' => (float) $data['jumlah'],
            'keterangan' => $data['keterangan'] ?? null,
            'id_pengeluaran' => null,
            'id_pembelian' => null,
            'id_gaji_bulanan' => null,
            'id_pembagian_laba' => null,
            'id_manajer_input' => $manajerId,
            'foto_bukti' => $fotoFilename,
        ]);

        return redirect()
            ->route('manajer.modal')
            ->with('success', 'Transaksi modal berhasil disimpan.');
    }
}
