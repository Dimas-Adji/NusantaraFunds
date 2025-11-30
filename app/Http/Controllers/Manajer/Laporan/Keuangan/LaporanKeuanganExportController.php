<?php

namespace App\Http\Controllers\Manajer\Laporan\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanKeuanganExport;

class LaporanKeuanganExportController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $format = $request->input('format', 'excel');
        $date = $request->input('date');

        if (!$date) {
            abort(400, 'Tanggal harus disertakan');
        }

        try {
            $tanggal = Carbon::parse($date);
        } catch (\Exception $e) {
            abort(400, 'Format tanggal tidak valid');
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

        $data = [
            'tanggal' => $tanggal->format('d M Y'),
            'pendapatan' => $pendapatan,
            'pengeluaran' => $pengeluaran,
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaRugi' => $labaRugi,
        ];

        if ($format === 'excel') {
            return $this->exportExcel($data);
        } elseif ($format === 'pdf') {
            return $this->exportPdf($data);
        }

        abort(400, 'Format tidak didukung');
    }

    private function exportExcel(array $data): Response
    {
        $fileName = 'laporan-keuangan-' . str_replace(' ', '-', strtolower($data['tanggal'])) . '.xlsx';
        
        return Excel::download(new LaporanKeuanganExport($data), $fileName);
    }

    private function exportPdf(array $data): Response
    {
        $pdf = \PDF::loadView('manajer.laporan-keuangan.exports.pdf', $data);
        
        $fileName = 'laporan-keuangan-' . str_replace(' ', '-', strtolower($data['tanggal'])) . '.pdf';
        
        return $pdf->download($fileName);
    }
}
