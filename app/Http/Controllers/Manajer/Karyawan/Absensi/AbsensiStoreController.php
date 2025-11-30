<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\PotonganPerhari;
use App\Models\PotonganPermenit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AbsensiStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'tanggal_absensi' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $tanggal = $data['tanggal_absensi'];

        $exists = Absensi::whereDate('tanggal', $tanggal)->exists();

        if ($exists) {
            $message = "Absensi untuk tanggal {$tanggal} sudah ada!";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->withInput()->with('error', $message);
        }

        $karyawanList = Karyawan::where('status_aktif', 1)
            ->orderBy('nama')
            ->get(['id_karyawan', 'nama']);

        if ($karyawanList->isEmpty()) {
            $message = 'Tidak ada karyawan aktif.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        $karyawanIds = $karyawanList->pluck('id_karyawan')->all();

        // Get potongan settings (global, not per karyawan)
        $potonganPerHari = PotonganPerhari::pluck('jumlah_potongan', 'jenis_absen');
        $potonganPerMenit = PotonganPermenit::orderBy('menit_ke')->get();

        $startTime = Carbon::createFromTimeString('08:00:00');

        DB::transaction(function () use ($request, $tanggal, $karyawanList, $potonganPerHari, $potonganPerMenit, $startTime) {
            foreach ($karyawanList as $karyawan) {
                $idKaryawan = $karyawan->id_karyawan;

                $statusHadir = $request->boolean("hadir.{$idKaryawan}") ? 'hadir' : 'tidak hadir';
                $keterangan = $request->input("keterangan.{$idKaryawan}");
                $jamMasuk = $statusHadir === 'hadir'
                    ? $request->input("jam_masuk.{$idKaryawan}")
                    : null;

                $jenisAbsen = 'alpha';

                if ($statusHadir === 'tidak hadir') {
                    $inputJenis = $request->input("jenis_absen.{$idKaryawan}");

                    if (in_array($inputJenis, ['alpha', 'sakit', 'izin', 'cuti'], true)) {
                        $jenisAbsen = $inputJenis;
                    }
                }

                $potPerHari = (float) ($potonganPerHari[$jenisAbsen] ?? 0);

                $terlambatMenit = 0;
                $potonganTerlambat = 0.0;
                $potonganAbsen = 0.0;

                if ($statusHadir === 'hadir' && $jamMasuk) {
                    $jamMasukCarbon = Carbon::createFromFormat('H:i', $jamMasuk);
                    $diffMinutes = $startTime->diffInMinutes($jamMasukCarbon, false);
                    $terlambatMenit = max(0, $diffMinutes);
                    
                    // Calculate potongan per menit based on terlambat
                    if ($terlambatMenit > 0) {
                        foreach ($potonganPerMenit as $potongan) {
                            if ($terlambatMenit >= $potongan->menit_ke) {
                                $potPerMenit = (float) $potongan->jumlah_potongan;
                            }
                        }
                        $potonganTerlambat = $terlambatMenit * $potPerMenit;
                    }
                } elseif ($statusHadir === 'tidak hadir' && $jenisAbsen === 'alpha') {
                    $potonganAbsen = $potPerHari;
                }

                $buktiSakit = null;

                if ($request->hasFile("bukti_sakit.{$idKaryawan}")) {
                    $file = $request->file("bukti_sakit.{$idKaryawan}");

                    if ($file->isValid()) {
                        $filename = 'bukti_sakit_' . $idKaryawan . '_' . $tanggal . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('bukti_sakit', $filename, 'public');
                        $buktiSakit = $filename;
                    }
                }

                $absensi = new Absensi();
                $absensi->id_absensi = (string) Str::uuid();
                $absensi->id_karyawan = $idKaryawan;
                $absensi->tanggal = $tanggal;
                $absensi->jam_masuk = $jamMasuk;
                $absensi->status_hadir = $statusHadir;
                $absensi->keterangan_absen = $keterangan;
                $absensi->terlambat_menit = $terlambatMenit;
                $absensi->potongan_terlambat = $potonganTerlambat;
                $absensi->potongan_absen = $potonganAbsen;
                $absensi->jenis_absen = $jenisAbsen;
                $absensi->bukti_sakit = $buktiSakit;
                $absensi->save();
            }
        });

        $message = "Absensi berhasil dicatat untuk tanggal {$tanggal}!";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('manajer.absensi')
            ->with('success', $message);
    }
}
