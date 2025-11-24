<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KaryawanIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $jabatanFilter = $request->input('jabatan');

        $statsKaryawan = [
            'total_karyawan' => Karyawan::count(),
            'aktif' => Karyawan::where('status_aktif', 1)->count(),
            'non_aktif' => Karyawan::where('status_aktif', 0)->count(),
            'total_jabatan' => Karyawan::distinct('id_jabatan')->count('id_jabatan'),
        ];

        $jabatanList = Jabatan::orderBy('nama_jabatan')->get();

        $karyawanQuery = Karyawan::query()
            ->with(['jabatan', 'shifts'])
            ->orderBy('nama');

        if ($searchQuery !== '') {
            $karyawanQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('nama', 'like', "%{$searchQuery}%")
                    ->orWhereHas('jabatan', function ($q) use ($searchQuery) {
                        $q->where('nama_jabatan', 'like', "%{$searchQuery}%");
                    })
                    ->orWhereRaw('CAST(gaji_pokok AS CHAR) LIKE ?', ["%{$searchQuery}%"]);
            });
        }

        if (!empty($jabatanFilter)) {
            $karyawanQuery->where('id_jabatan', $jabatanFilter);
        }

        $karyawanList = $karyawanQuery->paginate(30)->withQueryString();
        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.karyawan.partials.table-rows', compact('karyawanList'))->render(),
                    'pagination' => (string) $karyawanList->links(),
                    'stats' => [
                        'total_karyawan' => (int) ($statsKaryawan['total_karyawan'] ?? 0),
                        'aktif' => (int) ($statsKaryawan['aktif'] ?? 0),
                        'non_aktif' => (int) ($statsKaryawan['non_aktif'] ?? 0),
                        'total_jabatan' => (int) ($statsKaryawan['total_jabatan'] ?? 0),
                        'current_date' => $currentDate,
                    ],
                ],
            ]);
        }

        return view('manajer.karyawan.index', compact(
            'statsKaryawan',
            'karyawanList',
            'jabatanList',
            'searchQuery',
            'jabatanFilter',
            'currentDate'
        ));
    }
}
