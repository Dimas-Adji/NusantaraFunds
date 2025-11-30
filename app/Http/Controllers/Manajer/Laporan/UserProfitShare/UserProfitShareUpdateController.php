<?php

namespace App\Http\Controllers\Manajer\Laporan\UserProfitShare;

use App\Http\Controllers\Controller;
use App\Models\UserProfitShare;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserProfitShareUpdateController extends Controller
{
    public function __invoke(Request $request, string $id_share): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'persen' => 'required|numeric|min:0|max:100',
            'aktif' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', $validator->errors()->all())
            ], 422);
        }

        try {
            DB::beginTransaction();

            $profitShare = UserProfitShare::where('id_share', $id_share)->first();
            
            if (!$profitShare) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ], 404);
            }

            // Check total percentage for the role (excluding current record)
            $totalPersen = UserProfitShare::where('role', $profitShare->role)
                                         ->where('aktif', true)
                                         ->where('id_share', '!=', $id_share)
                                         ->sum('persen');

            if (($totalPersen + $request->persen) > 100 && $request->aktif) {
                return response()->json([
                    'success' => false,
                    'message' => 'Total persentase untuk role ' . ucfirst($profitShare->role) . ' tidak boleh melebihi 100%'
                ], 422);
            }

            // Update profit share
            $profitShare->update([
                'persen' => $request->persen,
                'aktif' => $request->aktif ?? false,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profit share berhasil diupdate',
                'data' => $profitShare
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
