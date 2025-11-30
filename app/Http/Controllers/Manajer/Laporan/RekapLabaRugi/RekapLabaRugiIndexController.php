<?php

namespace App\Http\Controllers\Manajer\Laporan\RekapLabaRugi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\BonusKaryawan;
use App\Models\GajiBulanan;
use App\Models\Karyawan;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RekapLabaRugiIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->toString();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $baseQuery = DB::table('rekap_laba_rugi');

        if (!empty($startDate)) {
            $baseQuery->whereDate('tanggal_awal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $baseQuery->whereDate('tanggal_akhir', '<=', $endDate);
        }

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->whereRaw('CAST(bulan AS CHAR) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('CAST(tahun AS CHAR) LIKE ?', ["%{$search}%"])
                    ->orWhere('tanggal_awal', 'like', "%{$search}%")
                    ->orWhere('tanggal_akhir', 'like', "%{$search}%");
            });
        }

        $sumPendapatan = (float) (clone $baseQuery)->sum('total_pendapatan');
        $sumPengeluaran = (float) (clone $baseQuery)->sum('total_pengeluaran');
        $sumLabaRugi = (float) (clone $baseQuery)->sum('laba_rugi');
        $rekapCount = (clone $baseQuery)->count();

        $rekapList = (clone $baseQuery)
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->paginate(15)
            ->withQueryString();

        $rekapList->getCollection()->transform(function ($rekap) {
            if (!is_null($rekap->tahun) && !is_null($rekap->bulan)) {
                $rekap->periode_label = Carbon::create((int) $rekap->tahun, (int) $rekap->bulan, 1)
                    ->locale('id')
                    ->translatedFormat('F Y');
            } else {
                $rekap->periode_label = null;
            }

            $rekap->is_laba_positive = ($rekap->laba_rugi ?? 0) >= 0;

            $rekap->tanggal_rekap_label = $rekap->tanggal_rekap
                ? Carbon::parse($rekap->tanggal_rekap)->format('Y-m-d H:i')
                : null;

            return $rekap;
        });

        return view('manajer.rekap-laba-rugi.index', [
            'rekapList' => $rekapList,
            'search' => $search,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'sumPendapatan' => $sumPendapatan,
            'sumPengeluaran' => $sumPengeluaran,
            'sumLabaRugi' => $sumLabaRugi,
            'rekapCount' => $rekapCount,
        ]);
    }

    private function prosesGajiBulan(Carbon $bulan): void
    {
        $startDate = $bulan->copy()->startOfMonth()->toDateString();
        $endDate = $bulan->copy()->endOfMonth()->toDateString();

        $karyawanList = Karyawan::where('status_aktif', 1)
            ->with('jabatan')
            ->get();

        if ($karyawanList->isEmpty()) {
            return;
        }

        $tahun = (int) $bulan->year;
        $bulanInt = (int) $bulan->month;

        $bonusPerKaryawan = BonusKaryawan::query()
            ->whereYear('bulan', $tahun)
            ->whereMonth('bulan', $bulanInt)
            ->groupBy('id_karyawan')
            ->select('id_karyawan', DB::raw('SUM(jumlah_bonus) as total_bonus'))
            ->pluck('total_bonus', 'id_karyawan');

        $potonganPerKaryawan = Absensi::query()
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy('id_karyawan')
            ->select('id_karyawan', DB::raw('SUM(potongan_terlambat + potongan_absen) as total_potongan'))
            ->pluck('total_potongan', 'id_karyawan');

        DB::transaction(function () use ($karyawanList, $bulan, $bonusPerKaryawan, $potonganPerKaryawan) {
            foreach ($karyawanList as $karyawan) {
                $idKaryawan = $karyawan->id_karyawan;

                $gajiPokok = (float) $karyawan->gaji_pokok;
                $tunjangan = (float) $karyawan->tunjangan;
                $totalBonus = (float) ($bonusPerKaryawan[$idKaryawan] ?? 0);
                $totalPotongan = (float) ($potonganPerKaryawan[$idKaryawan] ?? 0);

                $gajiBersih = max(0, $gajiPokok + $tunjangan + $totalBonus - $totalPotongan);

                $gaji = GajiBulanan::where('id_karyawan', $idKaryawan)
                    ->whereYear('bulan', $bulan->year)
                    ->whereMonth('bulan', $bulan->month)
                    ->first();

                if (!$gaji) {
                    $gaji = new GajiBulanan();
                    $gaji->id_gaji = (string) \Illuminate\Support\Str::uuid();
                    $gaji->id_karyawan = $idKaryawan;
                    $gaji->bulan = $bulan->toDateString();
                }

                $gaji->gaji_pokok = $gajiPokok;
                $gaji->tunjangan = $tunjangan;
                $gaji->total_bonus = $totalBonus;
                $gaji->total_potongan = $totalPotongan;
                $gaji->gaji_bersih = $gajiBersih;

                $gaji->save();
            }
        });
    }
}
