<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->get('search');
        $tipeTransaksi = $request->get('tipe_transaksi');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $bahanId = $request->get('bahan_id');
        
        // Query stok log dengan filters
        $query = StokLog::with(['bahan']);
        
        if ($search) {
            $query->whereHas('bahan', function($q) use ($search) {
                $q->where('nama_bahan', 'like', '%' . $search . '%');
            });
        }
        
        if ($tipeTransaksi) {
            $query->where('tipe_transaksi', $tipeTransaksi);
        }
        
        if ($startDate) {
            $query->whereDate('tanggal_transaksi', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->whereDate('tanggal_transaksi', '<=', $endDate);
        }
        
        if ($bahanId) {
            $query->where('id_bahan', $bahanId);
        }
        
        // Order by latest first
        $stokLogs = $query->orderBy('tanggal_transaksi', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->paginate(50);
        
        // Get bahan options untuk filter
        $bahanOptions = BahanBaku::orderBy('nama_bahan')
                                ->pluck('nama_bahan', 'id_bahan');
        
        // Get tipe transaksi options
        $tipeOptions = [
            'penggunaan' => 'Pemakaian Bahan',
            'penambahan' => 'Penambahan Stok',
            'adjustment' => 'Penyesuaian Stok'
        ];
        
        return view('manajer.bahan-baku.stok-log', compact(
            'stokLogs',
            'bahanOptions',
            'tipeOptions',
            'search',
            'tipeTransaksi',
            'startDate',
            'endDate',
            'bahanId'
        ));
    }
}
