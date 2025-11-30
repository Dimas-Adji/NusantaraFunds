<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PenggunaanBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemakaianBahanDestroyController extends Controller
{
    public function __invoke(Request $request, PenggunaanBahan $pemakaian)
    {
        DB::transaction(function () use ($pemakaian) {
            // Restore stok for this single item
            if ($pemakaian->id_bahan && $pemakaian->jumlah > 0) {
                BahanBaku::query()
                    ->where('id_bahan', $pemakaian->id_bahan)
                    ->update([
                        'stok' => DB::raw('stok + ' . $pemakaian->jumlah),
                    ]);
            }

            // Delete the single record
            $pemakaian->delete();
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
