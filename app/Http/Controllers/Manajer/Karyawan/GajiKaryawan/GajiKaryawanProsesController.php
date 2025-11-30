<?php

namespace App\Http\Controllers\Manajer\Karyawan\GajiKaryawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\BonusKaryawan;
use App\Models\GajiBulanan;
use App\Models\Karyawan;
use App\Services\ModalService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GajiKaryawanProsesController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bulan' => ['required', 'date_format:Y-m'],
        ]);

        $bulanInput = $data['bulan'];
        $bulanCarbon = Carbon::createFromFormat('Y-m', $bulanInput)->startOfMonth();
        $startDate = $bulanCarbon->copy()->startOfMonth()->toDateString();
        $endDate = $bulanCarbon->copy()->endOfMonth()->toDateString();

        $karyawanList = Karyawan::where('status_aktif', 1)
            ->with('jabatan')
            ->get();

        if ($karyawanList->isEmpty()) {
            return back()->with('error', 'Tidak ada karyawan aktif untuk diproses gajinya.');
        }

        $tahun = (int) $bulanCarbon->year;
        $bulan = (int) $bulanCarbon->month;

        $bonusPerKaryawan = BonusKaryawan::query()
            ->whereYear('bulan', $tahun)
            ->whereMonth('bulan', $bulan)
            ->groupBy('id_karyawan')
            ->select('id_karyawan', DB::raw('SUM(jumlah_bonus) as total_bonus'))
            ->pluck('total_bonus', 'id_karyawan');

        $potonganPerKaryawan = Absensi::query()
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('id_karyawan')
            ->select('id_karyawan', DB::raw('SUM(potongan_terlambat + potongan_absen) as total_potongan'))
            ->pluck('total_potongan', 'id_karyawan');

        $tahun = (int) $bulanCarbon->year;
        $bulanAngka = (int) $bulanCarbon->month;

        $sudahAdaGajiBulanIni = GajiBulanan::query()
            ->whereYear('bulan', $tahun)
            ->whereMonth('bulan', $bulanAngka)
            ->exists();

        if (! $sudahAdaGajiBulanIni) {
            $totalGajiBersih = 0.0;

            foreach ($karyawanList as $karyawan) {
                $idKaryawan = $karyawan->id_karyawan;

                $gajiPokok = (float) $karyawan->gaji_pokok;
                $tunjangan = (float) $karyawan->tunjangan;
                $totalBonus = (float) ($bonusPerKaryawan[$idKaryawan] ?? 0);
                $totalPotongan = (float) ($potonganPerKaryawan[$idKaryawan] ?? 0);

                $gajiBersih = max(0, $gajiPokok + $tunjangan + $totalBonus - $totalPotongan);
                $totalGajiBersih += $gajiBersih;
            }

            if ($totalGajiBersih > 0) {
                $ok = ModalService::tambahKeluar(
                    'gaji',
                    $totalGajiBersih,
                    'Gaji karyawan bulan ' . $bulanCarbon->format('F Y'),
                    [],
                    $request->user()?->id_user,
                );

                if (! $ok) {
                    return back()
                        ->withInput()
                        ->with('error', 'Modal tidak cukup untuk memproses gaji bulan ' . $bulanCarbon->format('F Y') . '.');
                }
            }
        }

        DB::transaction(function () use ($karyawanList, $bulanCarbon, $bonusPerKaryawan, $potonganPerKaryawan) {
            foreach ($karyawanList as $karyawan) {
                $idKaryawan = $karyawan->id_karyawan;

                $gajiPokok = (float) $karyawan->gaji_pokok;
                $tunjangan = (float) $karyawan->tunjangan;
                $totalBonus = (float) ($bonusPerKaryawan[$idKaryawan] ?? 0);
                $totalPotongan = (float) ($potonganPerKaryawan[$idKaryawan] ?? 0);

                $gajiBersih = max(0, $gajiPokok + $tunjangan + $totalBonus - $totalPotongan);

                $gaji = GajiBulanan::where('id_karyawan', $idKaryawan)
                    ->whereYear('bulan', $bulanCarbon->year)
                    ->whereMonth('bulan', $bulanCarbon->month)
                    ->first();

                if (!$gaji) {
                    $gaji = new GajiBulanan();
                    $gaji->id_gaji = (string) Str::uuid();
                    $gaji->id_karyawan = $idKaryawan;
                    $gaji->bulan = $bulanCarbon->toDateString();
                }

                $gaji->gaji_pokok = $gajiPokok;
                $gaji->tunjangan = $tunjangan;
                $gaji->total_bonus = $totalBonus;
                $gaji->total_potongan = $totalPotongan;
                $gaji->gaji_bersih = $gajiBersih;

                $gaji->save();
            }
        });

        return redirect()
            ->route('manajer.gaji-karyawan', ['bulan' => $bulanInput])
            ->with('success', 'Gaji karyawan berhasil diproses untuk bulan ' . $bulanCarbon->format('F Y') . '.');
    }
}
