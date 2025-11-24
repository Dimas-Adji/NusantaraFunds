<?php

namespace App\Http\Controllers\Manajer\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\GajiBulanan;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use App\Services\ModalService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RekapLabaRugiStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_awal' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
            'owner_persen' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'manajer_persen' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cadangan_persen' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'modal_bahan_persen' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $start = Carbon::parse($data['tanggal_awal'])->startOfDay();
        $end = Carbon::parse($data['tanggal_akhir'])->endOfDay();

        $pendapatanBase = Pendapatan::whereBetween('tanggal_pendapatan', [$start, $end]);
        $pengeluaranBase = Pengeluaran::whereBetween('tanggal', [$start, $end]);

        $totalPendapatan = (float) (clone $pendapatanBase)->sum('jumlah_pendapatan');
        $totalPengeluaran = (float) (clone $pengeluaranBase)->sum('jumlah');

        $bulanCarbon = $start->copy()->startOfMonth();

        $totalGaji = (float) GajiBulanan::query()
            ->whereYear('bulan', $bulanCarbon->year)
            ->whereMonth('bulan', $bulanCarbon->month)
            ->sum('gaji_bersih');

        $labaRugi = $totalPendapatan - ($totalPengeluaran + $totalGaji);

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

        if ($data['owner_persen'] !== null) {
            $ownerRate = ((float) $data['owner_persen']) / 100;
        }

        if ($data['manajer_persen'] !== null) {
            $manajerRate = ((float) $data['manajer_persen']) / 100;
        }

        if ($data['cadangan_persen'] !== null) {
            $cadanganRate = ((float) $data['cadangan_persen']) / 100;
        }

        if ($data['modal_bahan_persen'] !== null) {
            $modalRate = ((float) $data['modal_bahan_persen']) / 100;
        }

        $untukOwner = $labaRugi > 0 ? $labaRugi * $ownerRate : 0.0;
        $untukManajer = $labaRugi > 0 ? $labaRugi * $manajerRate : 0.0;
        $untukCadangan = $labaRugi > 0 ? $labaRugi * $cadanganRate : 0.0;
        $untukModalBahan = $labaRugi > 0 ? $labaRugi * $modalRate : 0.0;

        $manajerId = Auth::user()?->id_user;

        DB::transaction(function () use (
            $data,
            $bulanCarbon,
            $totalPendapatan,
            $totalPengeluaran,
            $totalGaji,
            $labaRugi,
            $untukOwner,
            $untukManajer,
            $untukCadangan,
            $untukModalBahan,
            $manajerId
        ) {
            $bulan = (int) $bulanCarbon->month;
            $tahun = (int) $bulanCarbon->year;

            $rekap = DB::table('rekap_laba_rugi')
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->first();

            $now = now();

            if ($rekap) {
                $rekapId = $rekap->id;

                DB::table('rekap_laba_rugi')
                    ->where('id', $rekapId)
                    ->update([
                        'total_pendapatan' => $totalPendapatan,
                        'total_pengeluaran' => $totalPengeluaran + $totalGaji,
                        'laba_rugi' => $labaRugi,
                        'tanggal_rekap' => $now,
                        'tanggal_awal' => $data['tanggal_awal'],
                        'tanggal_akhir' => $data['tanggal_akhir'],
                        'id_manajer_update' => $manajerId,
                        'updated_at' => $now,
                    ]);

                $pembagianIds = DB::table('pembagian_laba')
                    ->where('id_rekap_laba_rugi', $rekapId)
                    ->pluck('id');

                if ($pembagianIds->isNotEmpty()) {
                    DB::table('pembagian_laba_detail')
                        ->whereIn('id_pembagian_laba', $pembagianIds)
                        ->delete();

                    DB::table('pembagian_laba')
                        ->whereIn('id', $pembagianIds)
                        ->delete();
                }
            } else {
                $rekapId = (string) Str::uuid();

                DB::table('rekap_laba_rugi')->insert([
                    'id' => $rekapId,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'total_pendapatan' => $totalPendapatan,
                    'total_pengeluaran' => $totalPengeluaran + $totalGaji,
                    'laba_rugi' => $labaRugi,
                    'tanggal_rekap' => $now,
                    'tanggal_awal' => $data['tanggal_awal'],
                    'tanggal_akhir' => $data['tanggal_akhir'],
                    'is_rekap_ulang' => false,
                    'id_rekap_sebelumnya' => null,
                    'id_manajer_input' => $manajerId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            if ($labaRugi <= 0) {
                return;
            }

            $pembagianId = (string) Str::uuid();

            DB::table('pembagian_laba')->insert([
                'id' => $pembagianId,
                'id_rekap_laba_rugi' => $rekapId,
                'untuk_owner' => $untukOwner,
                'untuk_manajer' => $untukManajer,
                'untuk_cadangan' => $untukCadangan,
                'untuk_modal_bahan' => $untukModalBahan,
                'status_pembagian' => 'final',
                'tanggal_terjadi' => $now,
                'id_manajer_input' => $manajerId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($untukModalBahan > 0) {
                ModalService::tambahMasuk('dari_rekap', $untukModalBahan, 'Porsi modal dari rekap laba rugi', [
                    'id_pembagian_laba' => $pembagianId,
                ], $manajerId);
            }

            $owners = DB::table('user')
                ->where('role', 'owner')
                ->where('status_verifikasi', 'approved')
                ->get();

            if ($owners->count() > 0 && $untukOwner > 0) {
                $perOwner = $untukOwner / $owners->count();

                foreach ($owners as $owner) {
                    DB::table('pembagian_laba_detail')->insert([
                        'id_detail' => (string) Str::uuid(),
                        'id_pembagian_laba' => $pembagianId,
                        'id_user' => $owner->id_user,
                        'role' => 'owner',
                        'jumlah' => $perOwner,
                    ]);
                }
            }

            $manajers = DB::table('user')
                ->where('role', 'manajer')
                ->where('status_verifikasi', 'approved')
                ->get();

            if ($manajers->count() > 0 && $untukManajer > 0) {
                $perManajer = $untukManajer / $manajers->count();

                foreach ($manajers as $manajer) {
                    DB::table('pembagian_laba_detail')->insert([
                        'id_detail' => (string) Str::uuid(),
                        'id_pembagian_laba' => $pembagianId,
                        'id_user' => $manajer->id_user,
                        'role' => 'manajer',
                        'jumlah' => $perManajer,
                    ]);
                }
            }
        });

        return redirect()
            ->route('manajer.laporan-keuangan', [
                'start_date' => $data['tanggal_awal'],
                'end_date' => $data['tanggal_akhir'],
            ])
            ->with('success', 'Rekap laba rugi dan pembagian laba berhasil disimpan.');
    }
}
