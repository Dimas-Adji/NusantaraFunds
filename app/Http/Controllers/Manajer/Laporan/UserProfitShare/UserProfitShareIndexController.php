<?php

namespace App\Http\Controllers\Manajer\Laporan\UserProfitShare;

use App\Http\Controllers\Controller;
use App\Models\UserProfitShare;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserProfitShareIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        try {
            $query = UserProfitShare::with(['user' => function($query) {
                $query->select('id_user', 'nama_depan', 'nama_belakang', 'username', 'email', 'role');
            }]);

            // Search
            if ($request->search) {
                $search = $request->search;
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('nama_depan', 'like', '%' . $search . '%')
                      ->orWhere('nama_belakang', 'like', '%' . $search . '%')
                      ->orWhere('username', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            }

            // Filter by role
            if ($request->role_filter) {
                $query->where('role', $request->role_filter);
            }

            // Filter by status
            if ($request->status_filter !== null) {
                $query->where('aktif', $request->status_filter);
            }

            $profitShares = $query->orderBy('role', 'asc')
                                ->orderBy('created_at', 'desc')
                                ->paginate(10)
                                ->withQueryString();

            // Calculate summary data
            $summary = $this->calculateSummary();

            return view('manajer.user-profit-share.index', [
                'profitShares' => $profitShares,
                'totalOwner' => $summary['total_owner'],
                'totalManajer' => $summary['total_manajer'],
                'totalPersentaseOwner' => $summary['total_persen_owner'],
                'totalPersentaseManajer' => $summary['total_persen_manajer'],
            ]);
        } catch (\Exception $e) {
            // If tables don't exist, show empty data
            return view('manajer.user-profit-share.index', [
                'profitShares' => collect(),
                'totalOwner' => 0,
                'totalManajer' => 0,
                'totalPersentaseOwner' => 0,
                'totalPersentaseManajer' => 0,
            ]);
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
