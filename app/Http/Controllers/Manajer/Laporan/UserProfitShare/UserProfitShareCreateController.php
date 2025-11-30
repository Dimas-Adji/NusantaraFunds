<?php

namespace App\Http\Controllers\Manajer\Laporan\UserProfitShare;

use App\Http\Controllers\Controller;
use App\Models\UserProfitShare;
use Illuminate\View\View;

class UserProfitShareCreateController extends Controller
{
    public function __invoke(): View
    {
        try {
            // Calculate summary data
            $summary = $this->calculateSummary();
            
            // Get available users for dropdown (users who don't have profit share yet)
            $availableUsers = $this->getAvailableUsers();

            return view('manajer.user-profit-share.create', [
                'totalOwner' => $summary['total_owner'],
                'totalManajer' => $summary['total_manajer'],
                'totalPersentaseOwner' => $summary['total_persen_owner'],
                'totalPersentaseManajer' => $summary['total_persen_manajer'],
                'availableUsers' => $availableUsers,
            ]);
        } catch (\Exception $e) {
            // If tables don't exist, show empty data
            return view('manajer.user-profit-share.create', [
                'totalOwner' => 0,
                'totalManajer' => 0,
                'totalPersentaseOwner' => 0,
                'totalPersentaseManajer' => 0,
                'availableUsers' => collect(),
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

    private function getAvailableUsers()
    {
        $usersWithProfitShare = UserProfitShare::pluck('id_user')->toArray();
        
        return \App\Models\User::whereNotIn('id_user', $usersWithProfitShare)
            ->where('role', '!=', 'admin')
            ->select('id_user', 'nama_depan', 'nama_belakang', 'username', 'email', 'role')
            ->get();
    }
}
