<?php

namespace App\Http\Controllers\Manajer\Laporan\RekapLabaRugi;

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
            // Manual pembagian fields
            'manual_owner' => ['nullable', 'numeric', 'min:0'],
            'manual_manajer' => ['nullable', 'numeric', 'min:0'],
            'manual_modal_usaha' => ['nullable', 'numeric', 'min:0'],
        ]);

        $start = Carbon::parse($data['tanggal_awal'])->startOfDay();
        $end = Carbon::parse($data['tanggal_akhir'])->endOfDay();

        $pendapatanBase = Pendapatan::whereBetween('tanggal', [$start, $end]);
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

        // Get manual pembagian values (exclude user - already in gaji)
        $manualOwner = (float) ($data['manual_owner'] ?? 0);
        $manualManajer = (float) ($data['manual_manajer'] ?? 0);
        $manualModalUsaha = (float) ($data['manual_modal_usaha'] ?? 0);
        
        // Calculate total manual pembagian (exclude user - already in gaji)
        $totalManualPembagian = $manualOwner + $manualManajer + $manualModalUsaha;
        
        // Calculate otomatis pembagian (persentase-based)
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

        // Calculate otomatis amounts
        $otomatisOwner = $labaRugi > 0 ? $labaRugi * $ownerRate : 0.0;
        $otomatisManajer = $labaRugi > 0 ? $labaRugi * $manajerRate : 0.0;
        $otomatisCadangan = $labaRugi > 0 ? $labaRugi * $cadanganRate : 0.0;
        $otomatisModalBahan = $labaRugi > 0 ? $labaRugi * $modalRate : 0.0;
        
        // Total otomatis pembagian
        $totalOtomatisPembagian = $otomatisOwner + $otomatisManajer + $otomatisCadangan + $otomatisModalBahan;
        
        // Combine manual and otomatis (manual takes priority)
        $untukOwner = $manualOwner > 0 ? $manualOwner : $otomatisOwner;
        $untukManajer = $manualManajer > 0 ? $manualManajer : $otomatisManajer;
        $untukCadangan = $otomatisCadangan; // Cadangan always otomatis
        $untukModalBahan = $otomatisModalBahan; // Modal bahan always otomatis
        $untukUser = 0; // User tidak ada pembagian manual (sudah dapat gaji)
        $untukModalSelanjutnya = $manualModalUsaha; // Modal selanjutnya always manual
        
        // Calculate total pembagian
        $totalPembagian = $untukOwner + $untukManajer + $untukCadangan + $untukModalBahan + $untukUser + $untukModalSelanjutnya;
        
        // Validate total pembagian doesn't exceed laba rugi
        if ($totalPembagian > $labaRugi) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['total_pembagian' => 'Total pembagian (manual + otomatis) melebihi laba bersih yang tersedia.']);
        }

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
            $untukUser,
            $untukModalSelanjutnya,
            $totalPembagian,
            $totalManualPembagian,
            $totalOtomatisPembagian,
            $manualOwner,
            $manualManajer,
            $manualModalUsaha,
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
                'untuk_user' => $untukUser,
                'untuk_modal_selanjutnya' => $untukModalSelanjutnya,
                'user_persen' => $labaRugi > 0 ? ($untukUser / $labaRugi) : 0,
                'modal_selanjutnya_persen' => $labaRugi > 0 ? ($untukModalSelanjutnya / $labaRugi) : 0,
                'status_pembagian' => 'final',
                'tanggal_terjadi' => $now,
                'id_manajer_input' => $manajerId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            
            // Add modal usaha to modal transaksi if > 0
            if ($untukModalSelanjutnya > 0) {
                try {
                    if (class_exists('\App\Services\ModalService')) {
                        \App\Services\ModalService::tambahMasuk('dari_pembagian_laba', $untukModalSelanjutnya, 'Pembagian modal usaha dari rekap laba rugi', [
                            'id_pembagian_laba' => $pembagianId,
                            'tanggal_awal' => $data['tanggal_awal'],
                            'tanggal_akhir' => $data['tanggal_akhir'],
                            'manual_pembagian' => true,
                        ]);
                    } else {
                        // Fallback: direct insert to modal_transaksi
                        DB::table('modal_transaksi')->insert([
                            'id' => (string) Str::uuid(),
                            'jenis_transaksi' => 'masuk',
                            'jumlah' => $untukModalSelanjutnya,
                            'sumber' => 'dari_pembagian_laba',
                            'keterangan' => 'Pembagian modal usaha dari rekap laba rugi',
                            'tanggal_transaksi' => $now,
                            'id_user_input' => $manajerId,
                            'created_at' => $now,
                            'updated_at' => $now,
                            'metadata' => json_encode([
                                'id_pembagian_laba' => $pembagianId,
                                'tanggal_awal' => $data['tanggal_awal'],
                                'tanggal_akhir' => $data['tanggal_akhir'],
                                'manual_pembagian' => true,
                            ]),
                        ]);
                    }
                } catch (\Exception $e) {
                    // Log error but continue with transaction
                    \Log::error('Failed to add modal usaha: ' . $e->getMessage());
                }
            }

            if ($untukModalBahan > 0) {
                ModalService::tambahMasuk('dari_rekap', $untukModalBahan, 'Porsi modal dari rekap laba rugi', [
                    'id_pembagian_laba' => $pembagianId,
                ], $manajerId);
            }

            // Create pembagian detail records
            if ($untukOwner > 0) {
                // Check if manual or otomatis
                $ownerUserId = null;
                if ($manualOwner > 0) {
                    // Manual pembagian - get first owner
                    $ownerUserId = DB::table('user')->where('role', 'owner')->value('id_user');
                } else {
                    // Otomatis pembagian - use existing logic
                    $owners = DB::table('user')
                        ->where('role', 'owner')
                        ->where('status_verifikasi', 'approved')
                        ->get();

                    $ownerProfitShares = DB::table('user_profit_share')
                        ->where('aktif', true)
                        ->where('role', 'owner')
                        ->get();

                    if ($owners->isNotEmpty() && $ownerProfitShares->isNotEmpty()) {
                        $totalOwnerPersen = $ownerProfitShares->sum('persen');
                        $ownerProfitShares->each(function ($share) use ($pembagianId, $untukOwner, $totalOwnerPersen, $owners) {
                            $owner = $owners->where('id_user', $share->id_user)->first();
                            if ($owner) {
                                $jumlah = $untukOwner * ($share->persen / $totalOwnerPersen);
                                DB::table('pembagian_laba_detail')->insert([
                                    'id_detail' => (string) Str::uuid(),
                                    'id_pembagian_laba' => $pembagianId,
                                    'id_user' => $owner->id_user,
                                    'role' => 'owner',
                                    'jumlah' => $jumlah,
                                ]);
                            }
                        });
                    }
                }

                // If manual pembagian or no automatic logic worked
                if ($manualOwner > 0 && $ownerUserId) {
                    DB::table('pembagian_laba_detail')->insert([
                        'id_detail' => (string) Str::uuid(),
                        'id_pembagian_laba' => $pembagianId,
                        'id_user' => $ownerUserId,
                        'role' => 'owner',
                        'jumlah' => $untukOwner,
                    ]);
                }
            }

            if ($untukManajer > 0) {
                // Check if manual or otomatis
                if ($manualManajer > 0) {
                    // Manual pembagian - use current manager
                    if ($manajerId) {
                        DB::table('pembagian_laba_detail')->insert([
                            'id_detail' => (string) Str::uuid(),
                            'id_pembagian_laba' => $pembagianId,
                            'id_user' => $manajerId,
                            'role' => 'manajer',
                            'jumlah' => $untukManajer,
                        ]);
                    }
                } else {
                    // Otomatis pembagian - use existing logic
                    $manajerProfitShares = DB::table('user_profit_share')
                        ->where('aktif', true)
                        ->where('role', 'manajer')
                        ->get();

                    if ($manajerProfitShares->isNotEmpty()) {
                        $totalManajerPersen = $manajerProfitShares->sum('persen');
                        $manajerProfitShares->each(function ($share) use ($pembagianId, $untukManajer, $totalManajerPersen) {
                            $jumlah = $untukManajer * ($share->persen / $totalManajerPersen);
                            DB::table('pembagian_laba_detail')->insert([
                                'id_detail' => (string) Str::uuid(),
                                'id_pembagian_laba' => $pembagianId,
                                'id_user' => $share->id_user,
                                'role' => 'manajer',
                                'jumlah' => $jumlah,
                            ]);
                        });
                    }
                }
            }
        });

        $message = 'Rekap laba rugi dan pembagian laba berhasil disimpan.';
        if ($totalManualPembagian > 0) {
            $message .= ' Pembagian manual (Owner+Manajer+Modal): Rp ' . number_format($totalManualPembagian, 0, ',', '.') . 
                        ' (termasuk modal usaha: Rp ' . number_format($untukModalSelanjutnya, 0, ',', '.') . ')';
        }
        
        return redirect()
            ->route('manajer.laporan-keuangan', [
                'start_date' => $data['tanggal_awal'],
                'end_date' => $data['tanggal_akhir'],
            ])
            ->with('success', $message);
    }
}

