<?php

namespace App\Http\Controllers\Manajer\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PenggunaanBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemakaianBahanDestroyController extends Controller
{
    public function __invoke(Request $request, PenggunaanBahan $pemakaian)
    {
        $groupId = $pemakaian->id_transaksi_pemakaian ?: $pemakaian->id_penggunaan;

        DB::transaction(function () use ($groupId) {
            $items = PenggunaanBahan::query()
                ->where('id_transaksi_pemakaian', $groupId)
                ->get();

            foreach ($items as $item) {
                if ($item->id_bahan && $item->jumlah_digunakan > 0) {
                    BahanBaku::query()
                        ->where('id_bahan', $item->id_bahan)
                        ->update([
                            'stok' => DB::raw('stok + ' . $item->jumlah_digunakan),
                        ]);
                }
            }

            PenggunaanBahan::query()
                ->where('id_transaksi_pemakaian', $groupId)
                ->delete();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
            ]);
        }

        return redirect()
            ->route('manajer.pemakaian-bahan');
    }
}
