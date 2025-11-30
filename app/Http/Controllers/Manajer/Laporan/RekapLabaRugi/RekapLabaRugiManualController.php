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

class RekapLabaRugiManualController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $totalPendapatan = 0.0;
        $totalPengeluaran = 0.0;
        $totalGaji = 0.0;
        $labaRugi = 0.0;
        $gajiList = collect();
        $rows = collect();
        $periodeLabel = null;
        $pembagianLaba = null;

        if ($tanggalAwal && $tanggalAkhir) {
            $validated = $request->validate([
                'tanggal_awal' => ['required', 'date'],
                'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
            ]);

            $start = Carbon::parse($validated['tanggal_awal'])->startOfDay();
            $end = Carbon::parse($validated['tanggal_akhir'])->endOfDay();

            $pendapatanBase = Pendapatan::whereBetween('tanggal_pendapatan', [$start, $end]);
            $pengeluaranBase = Pengeluaran::whereBetween('tanggal', [$start, $end]);

            $totalPendapatan = (float) (clone $pendapatanBase)->sum('jumlah_pendapatan');
            $totalPengeluaran = (float) (clone $pengeluaranBase)->sum('jumlah');

            $bulanCarbon = $start->copy()->startOfMonth();

            $this->prosesGajiBulan($bulanCarbon);

            $gajiList = GajiBulanan::query()
                ->with(['karyawan.jabatan'])
                ->whereYear('bulan', $bulanCarbon->year)
                ->whereMonth('bulan', $bulanCarbon->month)
                ->orderBy('gaji_bersih', 'desc')
                ->get();

            $totalGaji = (float) $gajiList->sum('gaji_bersih');

            $pendapatanRows = (clone $pendapatanBase)
                ->orderBy('tanggal_pendapatan')
                ->get()
                ->map(function (Pendapatan $p) {
                    return [
                        'tanggal' => $p->tanggal_pendapatan,
                        'keterangan' => $p->sumber_pendapatan,
                        'jumlah' => (float) $p->jumlah_pendapatan,
                    ];
                });

            $pengeluaranRows = (clone $pengeluaranBase)
                ->orderBy('tanggal')
                ->get()
                ->map(function (Pengeluaran $p) {
                    return [
                        'tanggal' => $p->tanggal,
                        'keterangan' => $p->keterangan,
                        'jumlah' => (float) $p->jumlah,
                    ];
                });

            $pendapatanByDate = $pendapatanRows->groupBy('tanggal');
            $pengeluaranByDate = $pengeluaranRows->groupBy('tanggal');

            $allDates = $pendapatanByDate->keys()
                ->merge($pengeluaranByDate->keys())
                ->unique()
                ->sort();

            $rows = collect();

            foreach ($allDates as $tanggal) {
                $pendapatanList = $pendapatanByDate->get($tanggal, collect())->values();
                $pengeluaranList = $pengeluaranByDate->get($tanggal, collect())->values();

                $maxRows = max($pendapatanList->count(), $pengeluaranList->count());

                for ($i = 0; $i < $maxRows; $i++) {
                    $p = $pendapatanList[$i] ?? null;
                    $e = $pengeluaranList[$i] ?? null;

                    $rows->push([
                        'tanggal' => $tanggal,
                        'pendapatan_keterangan' => $p['keterangan'] ?? null,
                        'pendapatan_jumlah' => $p['jumlah'] ?? null,
                        'pengeluaran_keterangan' => $e['keterangan'] ?? null,
                        'pengeluaran_jumlah' => $e['jumlah'] ?? null,
                    ]);
                }
            }

            $labaRugi = $totalPendapatan - ($totalPengeluaran + $totalGaji);
            $periodeLabel = $bulanCarbon->translatedFormat('F Y');

            if ($labaRugi > 0) {
                $profitShareRows = DB::table('user_profit_share')
                    ->where('aktif', true)
                    ->get()
                    ->groupBy('role');

                $ownerRow = optional($profitShareRows->get('owner'))->first();
                $manajerRow = optional($profitShareRows->get('manajer'))->first();

                $ownerRate = $ownerRow ? (float) $ownerRow->persen : 0.40;
                $manajerRate = $manajerRow ? (float) $manajerRow->persen : 0.25;
                $cadanganRate = 0.15;
                $modalRate = 0.20;

                $pembagianLaba = [
                    'owner_persen' => $ownerRate,
                    'manajer_persen' => $manajerRate,
                    'cadangan_persen' => $cadanganRate,
                    'modal_bahan_persen' => $modalRate,
                    'untuk_owner' => $labaRugi * $ownerRate,
                    'untuk_manajer' => $labaRugi * $manajerRate,
                    'untuk_cadangan' => $labaRugi * $cadanganRate,
                    'untuk_modal_bahan' => $labaRugi * $modalRate,
                ];
            }
        }

        // Get penerima pembagian info
        $ownerInfo = DB::table('user')
            ->where('role', 'owner')
            ->where('status_verifikasi', 'approved')
            ->first();
            
        $manajerInfo = DB::table('user')
            ->where('role', 'manajer')
            ->where('status_verifikasi', 'approved')
            ->first();

        return view('manajer.rekap-laba-rugi.manual', [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'totalGaji' => $totalGaji,
            'labaRugi' => $labaRugi,
            'gajiList' => $gajiList,
            'rows' => $rows,
            'periodeLabel' => $periodeLabel,
            'pembagianLaba' => $pembagianLaba,
            'ownerInfo' => $ownerInfo,
            'manajerInfo' => $manajerInfo,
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

