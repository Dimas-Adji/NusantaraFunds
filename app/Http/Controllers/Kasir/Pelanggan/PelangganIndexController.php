<?php

namespace App\Http\Controllers\Kasir\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->toString();

        $query = Pelanggan::query()
            ->withCount('transaksi')
            ->orderBy('nama_pelanggan');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $totalPelanggan = Pelanggan::count();
        $totalPelangganWithTransaksi = Pelanggan::has('transaksi')->count();

        $pelangganList = $query->paginate(30)->withQueryString();

        return view('kasir.pelanggan.index', [
            'pelangganList' => $pelangganList,
            'search' => $search,
            'totalPelanggan' => $totalPelanggan,
            'totalPelangganWithTransaksi' => $totalPelangganWithTransaksi,
        ]);
    }
}
