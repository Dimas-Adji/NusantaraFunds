<?php

namespace App\Http\Controllers\Manajer\ShiftKaryawan;

use App\Http\Controllers\Controller;
use App\Models\ShiftKaryawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftKaryawanIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $search = $request->string('search')->toString();
        $hariFilter = $request->input('hari');

        $baseQuery = ShiftKaryawan::withCount('karyawans');

        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query
                    ->where('nama_shift', 'like', "%{$search}%")
                    ->orWhere('keterangan_shift', 'like', "%{$search}%");
            });
        }

        if (!empty($hariFilter)) {
            $baseQuery->where('hari', $hariFilter);
        }

        $rawShiftList = $baseQuery
            ->orderBy('nama_shift')
            ->orderBy('jam_masuk')
            ->orderBy('hari')
            ->get();

        $shiftList = $rawShiftList
            ->groupBy(function (ShiftKaryawan $shift) {
                return implode('|', [
                    $shift->nama_shift,
                    $shift->jam_masuk instanceof \DateTimeInterface ? $shift->jam_masuk->format('H:i:s') : (string) $shift->jam_masuk,
                    $shift->jam_keluar instanceof \DateTimeInterface ? $shift->jam_keluar->format('H:i:s') : (string) $shift->jam_keluar,
                    (string) $shift->keterangan_shift,
                ]);
            })
            ->map(function ($items) {
                $first = $items->first();

                $hariDisplay = $items
                    ->pluck('hari')
                    ->unique()
                    ->map(function ($hari) {
                        return ucfirst($hari);
                    })
                    ->join(', ');

                $first->hari_display = $hariDisplay;
                // Karena semua baris dalam grup mempunyai relasi karyawan yang sama,
                // cukup ambil jumlah karyawan dari salah satu baris (bukan dijumlahkan per hari).
                $first->karyawans_count = $items->max('karyawans_count');

                return $first;
            })
            ->values();

        $totalShiftRows = ShiftKaryawan::count();
        $totalGroupedShifts = $shiftList->count();
        $totalKaryawanLinked = $shiftList->sum(function ($item) {
            return (int) ($item->karyawans_count ?? 0);
        });

        $hariOptions = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.shift-karyawan.partials.table-rows', compact('shiftList', 'hariOptions'))->render(),
                    'stats' => [
                        'total_shift_rows' => (int) $totalShiftRows,
                        'total_grouped_shifts' => (int) $totalGroupedShifts,
                        'total_karyawan_linked' => (int) $totalKaryawanLinked,
                    ],
                ],
            ]);
        }

        return view('manajer.shift-karyawan.index', compact(
            'shiftList',
            'search',
            'hariFilter',
            'totalShiftRows',
            'totalGroupedShifts',
            'totalKaryawanLinked',
            'hariOptions'
        ));
    }
}
