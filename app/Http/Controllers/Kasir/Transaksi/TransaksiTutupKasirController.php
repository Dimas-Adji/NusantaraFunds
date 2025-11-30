<?php

namespace App\Http\Controllers\Kasir\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\KategoriPendapatan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiTutupKasirController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $sessionIsOpen = (bool) $request->session()->get('kasir_is_open', false);
        $sessionDate = $request->session()->get('kasir_open_date');

        if (! $sessionIsOpen || ! $sessionDate) {
            return redirect()
                ->route('kasir.transaksi.index')
                ->with('error', 'Kasir belum dibuka atau sudah ditutup. Tidak ada yang perlu ditutup.');
        }

        $user = $request->user();
        $startOfDay = Carbon::parse($sessionDate)->startOfDay();
        $endOfDay = Carbon::parse($sessionDate)->endOfDay();

        $summary = Transaksi::query()
            ->where('id_kasir', $user?->id_user)
            ->whereBetween('tanggal', [$startOfDay, $endOfDay])
            ->where('status_pembayaran', 'lunas')
            ->where('is_deleted', false)
            ->selectRaw('COUNT(*) as jumlah_transaksi, COALESCE(SUM(total_bayar), 0) as total_bayar')
            ->first();

        if (! $summary || (int) $summary->jumlah_transaksi === 0 || (float) $summary->total_bayar <= 0) {
            $request->session()->forget(['kasir_is_open', 'kasir_open_date']);

            return redirect()
                ->route('kasir.transaksi.index')
                ->with('warning', 'Tidak ada transaksi lunas untuk ditutup pada tanggal tersebut.');
        }

        $tanggalLabel = Carbon::parse($sessionDate)->format('Y-m-d');
        $sumberPendapatan = 'Penjualan menu kasir ' . ($user?->username ?? $user?->id_user) . ' tanggal ' . $tanggalLabel;

        $exists = Pendapatan::where('sumber_pendapatan', $sumberPendapatan)->exists();

        if ($exists) {
            $request->session()->forget(['kasir_is_open', 'kasir_open_date']);

            return redirect()
                ->route('kasir.transaksi.index')
                ->with('error', 'Tutup kasir untuk tanggal tersebut sudah pernah dilakukan.');
        }

        DB::transaction(function () use ($summary, $sumberPendapatan, $sessionDate) {
            // Auto create kategori "Penjualan Kasir" if not exists
            $kategori = KategoriPendapatan::firstOrCreate(
                ['nama_kategori' => 'Penjualan Kasir'],
                [
                    'id_kategori' => (string) Str::uuid(),
                    'id_manajer_input' => null,
                    'id_manajer_update' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            
            $pendapatan = new Pendapatan();
            $pendapatan->id_pendapatan = (string) Str::uuid();
            $pendapatan->id_kategori = $kategori->id_kategori;
            $pendapatan->sumber_pendapatan = $sumberPendapatan;
            $pendapatan->jumlah_pendapatan = (float) $summary->total_bayar;
            $pendapatan->tanggal_pendapatan = Carbon::parse($sessionDate)->endOfDay();
            $pendapatan->keterangan = 'Pendapatan otomatis dari tutup kasir.';
            $pendapatan->id_manajer_input = null;
            $pendapatan->save();
        });

        $request->session()->forget(['kasir_is_open', 'kasir_open_date']);

        return redirect()
            ->route('kasir.transaksi.index')
            ->with('success', 'Tutup kasir berhasil. Total pendapatan: Rp ' . number_format((float) $summary->total_bayar, 0, ',', '.'));
    }
}

