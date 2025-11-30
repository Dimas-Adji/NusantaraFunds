<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use App\Models\Pengeluaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembelianBahanDestroyController extends Controller
{
    public function __invoke(Request $request, PembelianBahan $pembelian): RedirectResponse|JsonResponse
    {
        $groupId = $pembelian->id_transaksi_pembelian;

        DB::transaction(function () use ($pembelian, $groupId) {
            $items = PembelianBahan::query()
                ->when($groupId, function ($query) use ($groupId) {
                    $query->where('id_transaksi_pembelian', $groupId);
                }, function ($query) use ($pembelian) {
                    $query->where('id_pembelian', $pembelian->id_pembelian);
                })
                ->get();

            if ($items->isEmpty()) {
                return;
            }

            $fotoBukti = $items->first()->foto_bukti;

            foreach ($items as $item) {
                if ($item->id_bahan && $item->jumlah > 0) {
                    BahanBaku::where('id_bahan', $item->id_bahan)->decrement('stok', $item->jumlah);
                }
            }

            if ($groupId) {
                Pengeluaran::query()
                    ->where('id_transaksi_pembelian', $groupId)
                    ->delete();
            }

            PembelianBahan::query()
                ->whereIn('id_pembelian', $items->pluck('id_pembelian'))
                ->delete();

            if ($fotoBukti) {
                Storage::disk('public')->delete('pembelian_bahan/' . $fotoBukti);
            }
        });

        $message = __('Transaksi pembelian dan pengeluaran terkait berhasil dihapus.');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('manajer.pembelian-bahan')
            ->with('success', $message);
    }
}
