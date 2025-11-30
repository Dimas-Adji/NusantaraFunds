<?php

namespace App\Http\Controllers\Manajer\BahanBaku\StokHarian;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokHarian;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class StokHarianIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        try {
            $tanggal = $request->input('tanggal');
            $search = $request->input('search');
            $satuanFilter = $request->input('satuan');
            $page = $request->input('page', 1);

            if (empty($tanggal)) {
                $tanggal = Carbon::today()->toDateString();
            }

            // Debug: Log parameter yang diterima
            Log::info('StokHarianIndexController - Parameters:', [
                'tanggal' => $tanggal,
                'search' => $search,
                'satuanFilter' => $satuanFilter,
                'page' => $page
            ]);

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
            
            // Debug: Log hasil query
            Log::info('StokHarianIndexController - Bahan List Count:', [
                'count' => $bahanList->count(),
                'total' => $bahanList->total(),
                'current_page' => $bahanList->currentPage(),
                'per_page' => $bahanList->perPage(),
                'query' => $bahanQuery->toSql(),
                'bindings' => $bahanQuery->getBindings()
            ]);
            
            // Get satuan options untuk filter
            $satuanOptions = BahanBaku::distinct()->pluck('satuan')->sort()->values();

            $stokHarian = StokHarian::with('details')
                ->whereDate('tanggal', $tanggal)
                ->first();

            $detailMap = [];

            if ($stokHarian) {
                foreach ($stokHarian->details as $detail) {
                    $detailMap[$detail->id_bahan] = $detail;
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
            $totalStokFisik = 0;
            $stokMenipisCount = 0;
            $stokHabisCount = 0;
            
            foreach ($allBahanList as $bahan) {
                $stokAkhir = isset($detailMap[$bahan->id_bahan]) 
                    ? $detailMap[$bahan->id_bahan]->stok_akhir 
                    : 0;
                    
                $totalStokFisik += $stokAkhir;
                
                if ($stokAkhir <= 0) {
                    $stokHabisCount++;
                } elseif ($stokAkhir <= 5) {
                    $stokMenipisCount++;
                }
            }

            // Debug: Log data yang akan dikirim ke view
            Log::info('StokHarianIndexController - Data to view:', [
                'totalBahan' => $totalBahan,
                'totalStokFisik' => $totalStokFisik,
                'stokMenipisCount' => $stokMenipisCount,
                'stokHabisCount' => $stokHabisCount,
                'satuanOptions' => $satuanOptions->toArray(),
                'detailMap' => count($detailMap)
            ]);

            return view('manajer.stok-harian.index', [
                'tanggal' => $tanggal,
                'bahanList' => $bahanList,
                'stokHarian' => $stokHarian,
                'detailMap' => $detailMap,
                'totalBahan' => $totalBahan,
                'totalStokFisik' => $totalStokFisik,
                'stokMenipisCount' => $stokMenipisCount,
                'stokHabisCount' => $stokHabisCount,
                'search' => $search,
                'satuanFilter' => $satuanFilter,
                'satuanOptions' => $satuanOptions,
            ]);

        } catch (\Exception $e) {
            // Log error yang terjadi
            Log::error('StokHarianIndexController - Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Kembalikan view dengan data default
            return view('manajer.stok-harian.index', [
                'tanggal' => $request->input('tanggal', now()->toDateString()),
                'bahanList' => collect(),
                'stokHarian' => null,
                'detailMap' => [],
                'totalBahan' => 0,
                'totalStokFisik' => 0,
                'stokMenipisCount' => 0,
                'stokHabisCount' => 0,
                'search' => '',
                'satuanFilter' => '',
                'satuanOptions' => collect(),
            ]);
        }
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
            
            // Get satuan options untuk filter
            $satuanOptions = BahanBaku::distinct()->pluck('satuan')->sort()->values();

            $stokHarian = StokHarian::with('details')
                ->whereDate('tanggal', $tanggal)
                ->first();

            $detailMap = [];

            if ($stokHarian) {
                foreach ($stokHarian->details as $detail) {
                    $detailMap[$detail->id_bahan] = $detail;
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
            $totalStokFisik = 0;
            $stokMenipisCount = 0;
            $stokHabisCount = 0;
            
            foreach ($allBahanList as $bahan) {
                $stokAkhir = isset($detailMap[$bahan->id_bahan]) 
                    ? $detailMap[$bahan->id_bahan]->stok_akhir 
                    : 0;
                    
                $totalStokFisik += $stokAkhir;
                
                if ($stokAkhir <= 0) {
                    $stokHabisCount++;
                } elseif ($stokAkhir <= 5) {
                    $stokMenipisCount++;
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'html' => view('manajer.stok-harian.partials.table-rows', [
                        'bahanList' => $bahanList,
                        'detailMap' => $detailMap,
                        'tanggal' => $tanggal,
                    ])->render(),
                    'pagination' => $bahanList->links('pagination::custom')->toHtml(),
                ],
                'meta' => [
                    'total_bahan' => $totalBahan,
                    'total_stok_fisik' => $totalStokFisik,
                    'stok_menipis_count' => $stokMenipisCount,
                    'stok_habis_count' => $stokHabisCount,
                    'current_page' => $bahanList->currentPage(),
                    'last_page' => $bahanList->lastPage(),
                    'per_page' => $bahanList->perPage(),
                    'total' => $bahanList->total(),
                    'from' => $bahanList->firstItem(),
                    'to' => $bahanList->lastItem(),
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('StokHarianIndexController Ajax - Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat data stok harian.'
            ], 500);
        }
    }
}
