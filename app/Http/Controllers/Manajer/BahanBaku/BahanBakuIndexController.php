<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BahanBakuIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $search = $request->string('search')->toString();
        $satuanFilter = $request->input('satuan');

        $query = BahanBaku::query()->orderBy('nama_bahan');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if (!empty($satuanFilter)) {
            $query->where('satuan', $satuanFilter);
        }

        $bahanList = $query->paginate(30)->withQueryString();

        $totalBahan = BahanBaku::count();
        $totalStok = (float) (BahanBaku::sum('stok') ?? 0);

        $stokMenipisThreshold = 5;

        $stokHabisCount = BahanBaku::where('stok', '<=', 0)->count();
        $stokMenipisCount = BahanBaku::where('stok', '>', 0)
            ->where('stok', '<=', $stokMenipisThreshold)
            ->count();

        $satuanOptions = BahanBaku::query()
            ->select('satuan')
            ->distinct()
            ->orderBy('satuan')
            ->pluck('satuan')
            ->all();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.bahan-baku.partials.table-rows', compact('bahanList'))->render(),
                    'pagination' => $bahanList->links('pagination::custom')->toHtml(),
                ],
                'meta' => [
                    'total_bahan' => $totalBahan,
                    'total_stok' => $totalStok,
                    'stok_menipis_count' => $stokMenipisCount,
                    'stok_habis_count' => $stokHabisCount,
                ],
            ]);
        }

        return view('manajer.bahan-baku.index', compact(
            'bahanList',
            'search',
            'satuanFilter',
            'totalBahan',
            'totalStok',
            'stokMenipisCount',
            'stokHabisCount',
            'satuanOptions',
        ));
    }
}
