<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\JsonResponse;

class AbsensiKaryawanAktifController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $karyawanList = Karyawan::where('status_aktif', 1)
            ->orderBy('nama')
            ->get(['id_karyawan', 'nama']);

        return response()->json([
            'status' => 'success',
            'data' => $karyawanList,
        ]);
    }
}
