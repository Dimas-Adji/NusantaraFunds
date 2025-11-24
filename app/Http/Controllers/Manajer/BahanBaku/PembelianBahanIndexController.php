<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembelianBahanIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id_bahan', 'nama_bahan', 'satuan']);

        $search = $request->string('search')->toString();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $bahanFilter = $request->input('bahan_filter');

        $pembelianQuery = PembelianBahan::query()
            ->with(['bahan', 'manajerInput'])
            ->orderByDesc('tanggal_pembelian');

        if ($search !== '') {
            $pembelianQuery->where(function ($query) use ($search) {
                $query
                    ->whereHas('bahan', function ($q) use ($search) {
                        $q->where('nama_bahan', 'like', "%{$search}%");
                    })
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereRaw('CAST(jumlah AS CHAR) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('CAST(total_harga AS CHAR) LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($bahanFilter)) {
            $pembelianQuery->where('id_bahan', $bahanFilter);
        }

        if (!empty($startDate)) {
            $pembelianQuery->whereDate('tanggal_pembelian', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pembelianQuery->whereDate('tanggal_pembelian', '<=', $endDate);
        }

        $pembelianList = $pembelianQuery->paginate(20)->withQueryString();

        return view('manajer.bahan-baku.pembelian', [
            'bahanList' => $bahanList,
            'pembelianList' => $pembelianList,
            'search' => $search,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'bahanFilter' => $bahanFilter,
        ]);
    }
}
