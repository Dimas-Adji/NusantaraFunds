<?php

namespace App\Http\Controllers\Kasir\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiTutupKasirShowController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $sessionIsOpen = (bool) $request->session()->get('kasir_is_open', false);
        $sessionDate = $request->session()->get('kasir_open_date');

        if (! $sessionIsOpen || ! $sessionDate) {
            return redirect()
                ->route('kasir.transaksi.create')
                ->with('error', 'Kasir belum dibuka atau sudah ditutup. Tidak ada data untuk ditutup.');
        }

        $user = $request->user();
        $startOfDay = Carbon::parse($sessionDate)->startOfDay();
        $endOfDay = Carbon::parse($sessionDate)->endOfDay();

        $transaksiList = Transaksi::query()
            ->with(['pelanggan'])
            ->where('id_kasir', $user?->id_user)
            ->whereBetween('tanggal', [$startOfDay, $endOfDay])
            ->where('status_pembayaran', 'lunas')
            ->where('is_deleted', false)
            ->orderBy('tanggal')
            ->get();

        $totalBayar = (float) $transaksiList->sum('total_bayar');
        $jumlahTransaksi = $transaksiList->count();
        $tanggalLabel = Carbon::parse($sessionDate)->format('d M Y');

        return view('kasir.transaksi.tutup-kasir', [
            'transaksiList' => $transaksiList,
            'totalBayar' => $totalBayar,
            'jumlahTransaksi' => $jumlahTransaksi,
            'tanggalLabel' => $tanggalLabel,
        ]);
    }
}
