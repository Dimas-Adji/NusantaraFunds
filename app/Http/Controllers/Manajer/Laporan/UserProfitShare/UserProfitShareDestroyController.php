<?php

namespace App\Http\Controllers\Manajer\Laporan\UserProfitShare;

use App\Http\Controllers\Controller;
use App\Models\UserProfitShare;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class UserProfitShareDestroyController extends Controller
{
    public function __invoke(string $id_share): JsonResponse
    {
        try {
            DB::beginTransaction();

            $profitShare = UserProfitShare::where('id_share', $id_share)->first();
            
            if (!$profitShare) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            $profitShare->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profit share berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
