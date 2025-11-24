<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HutangIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->toString();

        $baseQuery = Transaksi::query()
            ->with('pelanggan')
            ->where('status_pembayaran', 'pending');

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('id_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($qp) use ($search) {
                        $qp->where('nama_pelanggan', 'like', "%{$search}%")
                            ->orWhere('no_hp', 'like', "%{$search}%");
                    });
            });
        }

        $listQuery = (clone $baseQuery)->orderByDesc('tanggal');

        $hutangList = $listQuery->paginate(30)->withQueryString();

        $totalHutang = (clone $baseQuery)->sum('total_bayar');
        $jumlahHutang = (clone $baseQuery)->count();

        return view('kasir.hutang.index', [
            'hutangList' => $hutangList,
            'totalHutang' => $totalHutang,
            'jumlahHutang' => $jumlahHutang,
            'search' => $search,
        ]);
    }
}
