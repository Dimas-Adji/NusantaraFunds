<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AbsensiByTanggalController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $tanggal = $request->input('tanggal');

        if (empty($tanggal)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parameter tanggal wajib diisi.',
            ], 422);
        }

        $absensiList = Absensi::query()
            ->join('karyawan', 'karyawan.id_karyawan', '=', 'absensi.id_karyawan')
            ->whereDate('absensi.tanggal', $tanggal)
            ->orderBy('karyawan.nama')
            ->get([
                'absensi.id_absensi',
                'absensi.id_karyawan',
                'karyawan.nama',
                'absensi.status_hadir',
                'absensi.jam_masuk',
                'absensi.keterangan_absen',
                'absensi.jenis_absen',
                'absensi.bukti_sakit',
            ]);

        return response()->json([
            'status' => 'success',
            'data' => $absensiList,
        ]);
    }
}
