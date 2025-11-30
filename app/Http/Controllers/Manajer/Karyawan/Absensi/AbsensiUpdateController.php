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

class AbsensiUpdateController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'tanggal_absensi' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $tanggal = $data['tanggal_absensi'];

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

        $potonganPerHari = PotonganPerhari::whereIn('id_karyawan', $karyawanIds)
            ->pluck('jumlah_perhari', 'id_karyawan');

        $potonganPerMenit = PotonganPermenit::whereIn('id_karyawan', $karyawanIds)
            ->pluck('nominal_permenit', 'id_karyawan');

        $startTime = Carbon::createFromTimeString('08:00:00');

        DB::transaction(function () use ($request, $tanggal, $karyawanList, $potonganPerHari, $potonganPerMenit, $startTime) {
            $existingAbsensiByKaryawan = Absensi::whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('id_karyawan');

            Absensi::whereDate('tanggal', $tanggal)->delete();

            foreach ($karyawanList as $karyawan) {
                $idKaryawan = $karyawan->id_karyawan;
                $existing = $existingAbsensiByKaryawan->get($idKaryawan);

                $statusHadir = $request->boolean("hadir.{$idKaryawan}") ? 'hadir' : 'tidak hadir';
                $keterangan = $request->input("keterangan.{$idKaryawan}");
                $jamMasuk = $statusHadir === 'hadir'
                    ? $request->input("jam_masuk.{$idKaryawan}")
                    : null;

                $jenisAbsen = 'alpha';

                if ($statusHadir === 'tidak hadir' && $keterangan) {
                    $lower = mb_strtolower($keterangan);

                    if (str_contains($lower, 'sakit')) {
                        $jenisAbsen = 'sakit';
                    } elseif (str_contains($lower, 'izin')) {
                        $jenisAbsen = 'izin';
                    } elseif (str_contains($lower, 'cuti')) {
                        $jenisAbsen = 'cuti';
                    }
                }

                $potPerHari = (float) ($potonganPerHari[$idKaryawan] ?? 0);
                $potPerMenit = (float) ($potonganPerMenit[$idKaryawan] ?? 0);

                $terlambatMenit = 0;
                $potonganTerlambat = 0.0;
                $potonganAbsen = 0.0;

                if ($statusHadir === 'hadir' && $jamMasuk) {
                    $jamMasukCarbon = Carbon::createFromFormat('H:i', $jamMasuk);
                    $diffMinutes = $startTime->diffInMinutes($jamMasukCarbon, false);
                    $terlambatMenit = max(0, $diffMinutes);
                    $potonganTerlambat = $terlambatMenit * $potPerMenit;
                } elseif ($statusHadir === 'tidak hadir' && $jenisAbsen === 'alpha') {
                    $potonganAbsen = $potPerHari;
                }

                $buktiSakit = $existing?->bukti_sakit;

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

        $message = "Absensi berhasil diperbarui untuk tanggal {$tanggal}!";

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
