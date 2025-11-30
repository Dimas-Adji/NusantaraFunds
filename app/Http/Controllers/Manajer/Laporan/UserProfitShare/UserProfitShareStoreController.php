<?php

namespace App\Http\Controllers\Manajer\Laporan\UserProfitShare;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfitShare;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserProfitShareStoreController extends Controller
{
    public function __invoke(Request $request): JsonResponse|RedirectResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:user,id_user',
                'persen' => 'required|numeric|min:0.01|max:100',
                'aktif' => 'sometimes|boolean',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi gagal: ' . implode(', ', $validator->errors()->all())
                    ], 422);
                }
                
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::beginTransaction();

            // Check if user already has profit share
            $existing = UserProfitShare::where('id_user', $request->user_id)->first();
            if ($existing) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'User sudah memiliki profit share'
                    ], 422);
                }
                
                return redirect()->back()
                    ->with('error', 'User sudah memiliki profit share')
                    ->withInput();
            }

            // Get user data
            $user = User::find($request->user_id);
            if (!$user) {
                return redirect()->back()
                    ->with('error', 'User tidak ditemukan')
                    ->withInput();
            }
            
            // Check total percentage for the role
            $totalPersen = UserProfitShare::where('role', $user->role)
                                         ->where('aktif', true)
                                         ->sum('persen');

            if (($totalPersen + $request->persen) > 100) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Total persentase untuk role ' . ucfirst($user->role) . ' tidak boleh melebihi 100%'
                    ], 422);
                }
                
                return redirect()->back()
                    ->with('error', 'Total persentase untuk role ' . ucfirst($user->role) . ' tidak boleh melebihi 100%')
                    ->withInput();
            }

            // Create profit share
            $data = [
                'id_share' => (string) Str::uuid(),
                'id_user' => $request->user_id,
                'role' => $user->role,
                'persen' => $request->persen,
                'aktif' => $request->has('aktif') ? filter_var($request->aktif, FILTER_VALIDATE_BOOLEAN) : true,
            ];
            
            $profitShare = UserProfitShare::create($data);

            DB::commit();

            if ($request->expectsJson()) {
                // Calculate new summary
                $summary = $this->calculateSummary();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Profit share berhasil ditambahkan',
                    'data' => $profitShare,
                    'summary' => $summary
                ]);
            }

            return redirect()
                ->route('manajer.user-profit-share.index')
                ->with('success', 'Profit share berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function calculateSummary(): array
    {
        $ownerShares = UserProfitShare::where('role', 'owner')->get();
        $manajerShares = UserProfitShare::where('role', 'manajer')->get();

        return [
            'total_owner' => $ownerShares->count(),
            'total_manajer' => $manajerShares->count(),
            'total_persen_owner' => $ownerShares->sum('persen'),
            'total_persen_manajer' => $manajerShares->sum('persen'),
        ];
    }
}
