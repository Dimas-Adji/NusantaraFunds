<?php

namespace App\Http\Controllers\Manajer\Laporan\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanKeuanganShowController extends Controller
{
    public function __invoke(Request $request, string $date): View
    {
        try {
            $tanggal = Carbon::parse($date);
        } catch (\Exception $e) {
            abort(404, 'Tanggal tidak valid');
        }

        // Fetch detailed pendapatan data
        $pendapatan = Pendapatan::whereDate('tanggal_pendapatan', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get([
                'id_pendapatan',
                'sumber_pendapatan',
                'jumlah_pendapatan',
                'keterangan',
                'tanggal_pendapatan',
                'created_at'
            ]);

        // Fetch detailed pengeluaran data
        $pengeluaran = Pengeluaran::whereDate('tanggal', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get([
                'id_pengeluaran',
                'keterangan',
                'jumlah',
                'tanggal',
                'created_at'
            ]);

        $totalPendapatan = $pendapatan->sum('jumlah_pendapatan');
        $totalPengeluaran = $pengeluaran->sum('jumlah');
        $labaRugi = $totalPendapatan - $totalPengeluaran;
        $jumlahPendapatan = $pendapatan->count();
        $jumlahPengeluaran = $pengeluaran->count();

        return view('manajer.laporan-keuangan.show', [
            'tanggal' => $tanggal->format('d M Y'),
            'date' => $date,
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran,
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaRugi' => $labaRugi,
            'jumlahPendapatan' => $jumlahPendapatan,
            'jumlahPengeluaran' => $jumlahPengeluaran,
            'request' => $request,
        ]);
    }
}
