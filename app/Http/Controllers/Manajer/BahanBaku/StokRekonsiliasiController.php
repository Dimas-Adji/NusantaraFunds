<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokHarian;
use App\Models\StokHarianDetail;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StokRekonsiliasiController extends Controller
{
    public function __invoke(Request $request)
    {
        $tanggal = $request->get('tanggal', now()->toDateString());
        $search = $request->get('search');
        $satuanFilter = $request->get('satuan');
        
        // Query bahan dengan search dan filter
        $bahanQuery = BahanBaku::query();
        
        if ($search) {
            $bahanQuery->where(function($q) use ($search) {
                $q->where('nama_bahan', 'like', '%' . $search . '%')
                  ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }
        
        if ($satuanFilter) {
            $bahanQuery->where('satuan', $satuanFilter);
        }
        
        // Pagination 30 data per page
        $bahanList = $bahanQuery->orderBy('nama_bahan')->paginate(30);
        
        // Get stok sistem (real-time)
        $stokSistem = $bahanList->pluck('stok', 'id_bahan');
        
        // Get stok harian (fisik) untuk tanggal tertentu
        $stokHarian = StokHarian::whereDate('tanggal', $tanggal)->first();
        $detailMap = [];
        $selisih = [];
        
        if ($stokHarian) {
            $stokHarianDetails = StokHarianDetail::where('id_stok_harian', $stokHarian->id_stok_harian)
                ->get()
                ->keyBy('id_bahan');
            
            $detailMap = $stokHarianDetails;
            
            foreach ($bahanList as $bahan) {
                $stokFisik = isset($detailMap[$bahan->id_bahan]) 
                    ? $detailMap[$bahan->id_bahan]->stok_akhir 
                    : 0;
                $selisih[$bahan->id_bahan] = $stokFisik - ($stokSistem[$bahan->id_bahan] ?? 0);
            }
        } else {
            // Jika belum ada stok harian, anggap stok fisik sama dengan sistem
            foreach ($bahanList as $bahan) {
                $selisih[$bahan->id_bahan] = 0;
            }
        }
        
        // Calculate summary data (hitung dari semua data, bukan hanya yang di page ini)
        $allBahanQuery = BahanBaku::query();
        if ($search) {
            $allBahanQuery->where(function($q) use ($search) {
                $q->where('nama_bahan', 'like', '%' . $search . '%')
                  ->orWhere('keterangan', 'like', '%' . $search . '%');
            });
        }
        if ($satuanFilter) {
            $allBahanQuery->where('satuan', $satuanFilter);
        }
        $allBahanList = $allBahanQuery->orderBy('nama_bahan')->get();
        
        $totalBahan = $allBahanList->count();
        $totalSelisih = 0;
        $stokLebihCount = 0;
        $stokKurangCount = 0;
        
        // Get all stok harian details for summary calculation
        $allStokHarian = StokHarian::whereDate('tanggal', $tanggal)->first();
        $allDetailMap = [];
        if ($allStokHarian) {
            $allDetailMap = StokHarianDetail::where('id_stok_harian', $allStokHarian->id_stok_harian)
                ->get()
                ->pluck('stok_akhir', 'id_bahan');
        }
        
        foreach ($allBahanList as $bahan) {
            $stokSistem = $bahan->stok ?? 0;
            $stokFisik = $allDetailMap[$bahan->id_bahan] ?? 0;
            $selisihValue = $stokFisik - $stokSistem;
            
            $totalSelisih += abs($selisihValue);
            
            if ($selisihValue > 0) {
                $stokLebihCount++;
            } elseif ($selisihValue < 0) {
                $stokKurangCount++;
            }
        }
        
        // Get satuan options untuk filter
        $satuanOptions = BahanBaku::distinct()->pluck('satuan')->sort()->values();
        
        return view('manajer.bahan-baku.stok-rekonsiliasi', compact(
            'bahanList',
            'detailMap',
            'selisih',
            'tanggal',
            'search',
            'satuanFilter',
            'satuanOptions',
            'totalBahan',
            'totalSelisih',
            'stokLebihCount',
            'stokKurangCount'
        ));
    }
    
    public function ajax(Request $request): JsonResponse
    {
        try {
            $tanggal = $request->input('tanggal');
            $search = $request->input('search');
            $satuanFilter = $request->input('satuan');
            $page = $request->input('page', 1);

            if (empty($tanggal)) {
                $tanggal = Carbon::today()->toDateString();
            }

            // Query bahan dengan search dan filter
            $bahanQuery = BahanBaku::query();
            
            if ($search) {
                $bahanQuery->where(function($q) use ($search) {
                    $q->where('nama_bahan', 'like', '%' . $search . '%')
                      ->orWhere('keterangan', 'like', '%' . $search . '%');
                });
            }
            
            if ($satuanFilter) {
                $bahanQuery->where('satuan', $satuanFilter);
            }
            
            // Pagination 30 data per page
            $bahanList = $bahanQuery->orderBy('nama_bahan')->paginate(30, ['*'], 'page', $page);
            
            // Get stok harian (fisik) untuk tanggal tertentu
            $stokHarian = StokHarian::whereDate('tanggal', $tanggal)->first();
            $detailMap = [];
            
            if ($stokHarian) {
                $detailMap = StokHarianDetail::where('id_stok_harian', $stokHarian->id_stok_harian)
                    ->get()
                    ->keyBy('id_bahan');
            }
            
            // Calculate summary data (hitung dari semua data, bukan hanya yang di page ini)
            $allBahanQuery = BahanBaku::query();
            if ($search) {
                $allBahanQuery->where(function($q) use ($search) {
                    $q->where('nama_bahan', 'like', '%' . $search . '%')
                      ->orWhere('keterangan', 'like', '%' . $search . '%');
                });
            }
            if ($satuanFilter) {
                $allBahanQuery->where('satuan', $satuanFilter);
            }
            $allBahanList = $allBahanQuery->orderBy('nama_bahan')->get();
            
            $totalBahan = $allBahanList->count();
            $totalSelisih = 0;
            $stokLebihCount = 0;
            $stokKurangCount = 0;
            
            // Get all stok harian details for summary calculation
            $allStokHarian = StokHarian::whereDate('tanggal', $tanggal)->first();
            $allDetailMap = [];
            if ($allStokHarian) {
                $allDetailMap = StokHarianDetail::where('id_stok_harian', $allStokHarian->id_stok_harian)
                    ->get()
                    ->pluck('stok_akhir', 'id_bahan');
            }
            
            foreach ($allBahanList as $bahan) {
                $stokSistem = $bahan->stok ?? 0;
                $stokFisik = $allDetailMap[$bahan->id_bahan] ?? 0;
                $selisihValue = $stokFisik - $stokSistem;
                
                $totalSelisih += abs($selisihValue);
                
                if ($selisihValue > 0) {
                    $stokLebihCount++;
                } elseif ($selisihValue < 0) {
                    $stokKurangCount++;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'html' => view('manajer.bahan-baku.partials.rekonsiliasi-table-rows', [
                        'bahanList' => $bahanList,
                        'detailMap' => $detailMap,
                    ])->render(),
                    'pagination' => $bahanList->links('pagination::custom')->toHtml(),
                ],
                'meta' => [
                    'total_bahan' => $totalBahan,
                    'total_selisih' => $totalSelisih,
                    'stok_lebih_count' => $stokLebihCount,
                    'stok_kurang_count' => $stokKurangCount,
                    'current_page' => $bahanList->currentPage(),
                    'last_page' => $bahanList->lastPage(),
                    'per_page' => $bahanList->perPage(),
                    'total' => $bahanList->total(),
                    'from' => $bahanList->firstItem(),
                    'to' => $bahanList->lastItem(),
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('StokRekonsiliasiController Ajax - Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat data rekonsiliasi stok.'
            ], 500);
        }
    }
}
