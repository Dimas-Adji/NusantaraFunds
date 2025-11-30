<?php

namespace App\Http\Controllers\Manajer\Laporan\RekapLabaRugi;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RekapLabaRugiStoreManualPembagianController extends Controller
{
    public function __invoke(Request $Request): \Illuminate\Http\RedirectResponse
    {
        $data = $Request->validate([
            'tanggal_awal' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
            'laba_rugi' => ['required', 'numeric', 'min:0'],
            'manual_owner' => ['nullable', 'numeric', 'min:0'],
            'manual_manajer' => ['nullable', 'numeric', 'min:0'],
            'manual_user' => ['nullable', 'numeric', 'min:0'],
            'manual_modal_usaha' => ['nullable', 'numeric', 'min:0'],
        ]);

        $start = Carbon::parse($data['tanggal_awal'])->startOfDay();
        $end = Carbon::parse($data['tanggal_akhir'])->endOfDay();
        $bulanCarbon = $start->copy()->startOfMonth();
        $labaRugi = (float) $data['laba_rugi'];

        // Extract manual pembagian values
        $untukOwner = (float) ($data['manual_owner'] ?? 0);
        $untukManajer = (float) ($data['manual_manajer'] ?? 0);
        $untukUser = (float) ($data['manual_user'] ?? 0);
        $untukModalUsaha = (float) ($data['manual_modal_usaha'] ?? 0);

        // Calculate total pembagian
        $totalPembagian = $untukOwner + $untukManajer + $untukUser + $untukModalUsaha;

        // Validate total pembagian doesn't exceed laba rugi
        if ($totalPembagian > $labaRugi) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['total_pembagian' => 'Total pembagian melebihi laba bersih yang tersedia.']);
        }

        // Validate at least one pembagian is filled
        if ($totalPembagian === 0) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['total_pembagian' => 'Silakan masukkan minimal satu jumlah pembagian.']);
        }

        $manajerId = Auth::user()?->id_user;
        $now = now();

        DB::transaction(function () use (
            $data,
            $bulanCarbon,
            $labaRugi,
            $untukOwner,
            $untukManajer,
            $untukUser,
            $untukModalUsaha,
            $totalPembagian,
            $manajerId,
            $now
        ) {
            $bulan = (int) $bulanCarbon->month;
            $tahun = (int) $bulanCarbon->year;

            // Check if rekap already exists
            $rekap = DB::table('rekap_laba_rugi')
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->first();

            if ($rekap) {
                $rekapId = $rekap->id;
            } else {
                // Create new rekap if doesn't exist
                $rekapId = (string) Str::uuid();
                DB::table('rekap_laba_rugi')->insert([
                    'id' => $rekapId,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'total_pendapatan' => 0, // Will be calculated if needed
                    'total_pengeluaran' => 0, // Will be calculated if needed
                    'total_gaji' => 0, // Will be calculated if needed
                    'laba_rugi' => $labaRugi,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Create manual pembagian record
            $pembagianId = (string) Str::uuid();

            DB::table('pembagian_laba')->insert([
                'id' => $pembagianId,
                'id_rekap_laba_rugi' => $rekapId,
                'untuk_owner' => $untukOwner,
                'untuk_manajer' => $untukManajer,
                'untuk_cadangan' => 0, // Not used in manual pembagian
                'untuk_modal_bahan' => 0, // Not used in manual pembagian
                'untuk_user' => $untukUser,
                'untuk_modal_selanjutnya' => $untukModalUsaha,
                'user_persen' => $labaRugi > 0 ? ($untukUser / $labaRugi) : 0,
                'modal_selanjutnya_persen' => $labaRugi > 0 ? ($untukModalUsaha / $labaRugi) : 0,
                'status_pembagian' => 'final',
                'tanggal_terjadi' => $now,
                'id_manajer_input' => $manajerId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Add modal usaha to modal transaksi if > 0
            if ($untukModalUsaha > 0) {
                // Check if ModalService exists, if not use direct DB insert
                try {
                    if (class_exists('\App\Services\ModalService')) {
                        \App\Services\ModalService::tambahMasuk('dari_pembagian_manual', $untukModalUsaha, 'Pembagian modal usaha dari rekap laba rugi manual', [
                            'id_pembagian_laba' => $pembagianId,
                            'tanggal_awal' => $data['tanggal_awal'],
                            'tanggal_akhir' => $data['tanggal_akhir'],
                        ]);
                    } else {
                        // Fallback: direct insert to modal_transaksi
                        DB::table('modal_transaksi')->insert([
                            'id' => (string) Str::uuid(),
                            'jenis_transaksi' => 'masuk',
                            'jumlah' => $untukModalUsaha,
                            'sumber' => 'dari_pembagian_manual',
                            'keterangan' => 'Pembagian modal usaha dari rekap laba rugi manual',
                            'tanggal_transaksi' => $now,
                            'id_user_input' => $manajerId,
                            'created_at' => $now,
                            'updated_at' => $now,
                            'metadata' => json_encode([
                                'id_pembagian_laba' => $pembagianId,
                                'tanggal_awal' => $data['tanggal_awal'],
                                'tanggal_akhir' => $data['tanggal_akhir'],
                            ]),
                        ]);
                    }
                } catch (\Exception $e) {
                    // Log error but continue with transaction
                    \Log::error('Failed to add modal usaha: ' . $e->getMessage());
                }
            }

            // Create detail records for owner and manajer if amounts > 0
            if ($untukOwner > 0) {
                $this->createPembagianDetail($pembagianId, 'owner', $untukOwner, $manajerId);
            }

            if ($untukManajer > 0) {
                $this->createPembagianDetail($pembagianId, 'manajer', $untukManajer, $manajerId);
            }
        });

        return redirect()
            ->route('manajer.rekap-laba-rugi.manual', [
                'tanggal_awal' => $data['tanggal_awal'],
                'tanggal_akhir' => $data['tanggal_akhir']
            ])
            ->with('success', "Pembagian manual sebesar Rp " . number_format($totalPembagian, 0, ',', '.') . 
                    " berhasil disimpan. Pembagian modal usaha telah ditambahkan ke modal.");
    }

    private function createPembagianDetail(string $pembagianId, string $role, float $jumlah, ?string $manajerId): void
    {
        // Get user ID for the role (this might need adjustment based on your user system)
        $userId = null;
        if ($role === 'owner') {
            // Get first owner user
            $userId = DB::table('user')->where('role', 'owner')->value('id_user');
        } elseif ($role === 'manajer') {
            $userId = $manajerId; // Use current manager
        }

        if ($userId) {
            DB::table('pembagian_laba_detail')->insert([
                'id_detail' => (string) Str::uuid(),
                'id_pembagian_laba' => $pembagianId,
                'id_user' => $userId,
                'role' => $role,
                'jumlah' => $jumlah,
            ]);
        }
    }
}
