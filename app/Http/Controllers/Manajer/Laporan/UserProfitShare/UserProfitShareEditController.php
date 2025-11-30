<?php

namespace App\Http\Controllers\Manajer\Laporan\UserProfitShare;

use App\Http\Controllers\Controller;
use App\Models\UserProfitShare;
use Illuminate\Http\JsonResponse;

class UserProfitShareEditController extends Controller
{
    public function __invoke(string $id_share): JsonResponse
    {
        $profitShare = UserProfitShare::with('user')->where('id_share', $id_share)->first();
        
        if (!$profitShare) {
            return response()->json([
                'success' => false,
                'message' => 'Profit share tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $profitShare
        ]);
    }
}
