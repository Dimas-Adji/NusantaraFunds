<?php

namespace App\Http\Controllers\Manajer\Laporan\UserProfitShare;

use App\Http\Controllers\Controller;
use App\Models\UserProfitShare;
use App\Models\PembagianLabaDetail;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserProfitShareExportController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $query = UserProfitShare::with(['user']);

        // Apply same filters as index
        if ($request->search) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('username', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->role_filter) {
            $query->where('role', $request->role_filter);
        }

        if ($request->status_filter !== null) {
            $query->where('aktif', $request->status_filter);
        }

        $profitShares = $query->orderBy('role', 'asc')
                            ->orderBy('created_at', 'desc')
                            ->get();

        $filename = 'user_profit_share_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        // You can implement Excel export here using Laravel Excel or similar
        // For now, return CSV format
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($profitShares) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, ['No', 'Nama User', 'Username', 'Email', 'Role', 'Persentase', 'Status', 'Total Diterima', 'Tanggal Dibuat']);
            
            foreach ($profitShares as $index => $profitShare) {
                fputcsv($file, [
                    $index + 1,
                    $profitShare->user->nama ?? 'N/A',
                    $profitShare->user->username ?? 'N/A',
                    $profitShare->user->email ?? 'N/A',
                    ucfirst($profitShare->role),
                    $profitShare->persen . '%',
                    $profitShare->aktif ? 'Aktif' : 'Tidak Aktif',
                    'Rp ' . number_format($this->calculateTotalDiterima($profitShare) ?? 0, 0, ',', '.'),
                    $profitShare->created_at->format('d/m/Y H:i')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function calculateTotalDiterima($profitShare): float
    {
        try {
            // Calculate total amount received from pembagian_laba_detail
            $totalDiterima = PembagianLabaDetail::where('id_user', $profitShare->id_user)
                                               ->sum('jumlah');
            
            return (float) $totalDiterima;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
