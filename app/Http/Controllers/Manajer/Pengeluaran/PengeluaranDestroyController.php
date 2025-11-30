<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Services\ModalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengeluaranDestroyController extends Controller
{
    public function __invoke(Request $request, Pengeluaran $pengeluaran): RedirectResponse|JsonResponse
    {
        try {
            DB::beginTransaction();

            // Kembalikan modal usaha
            $jumlah = (float) $pengeluaran->jumlah;
            if ($jumlah > 0) {
                try {
                    ModalService::tambahMasuk(
                        'pengeluaran',
                        $jumlah,
                        'Pengembalian modal dari pengeluaran yang dihapus: ' . $pengeluaran->nama_pengeluaran,
                        ['id_pengeluaran' => $pengeluaran->id_pengeluaran],
                        $request->user()?->id_user,
                    );
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal mengembalikan modal usaha: ' . $e->getMessage()
                    ], 422);
                }
            }

            // Hapus foto bukti jika ada
            if ($pengeluaran->foto_bukti) {
                Storage::disk('public')->delete('pengeluaran/' . $pengeluaran->foto_bukti);
            }

            $id = $pengeluaran->id_pengeluaran;
            $namaPengeluaran = $pengeluaran->nama_pengeluaran;
            $jumlah = $pengeluaran->jumlah;

            // Hapus data modal transaksi yang terkait dengan pengeluaran ini terlebih dahulu
            \App\Models\ModalTransaksi::where('id_pengeluaran', $pengeluaran->id_pengeluaran)->delete();

            // Hapus data pengeluaran
            $pengeluaran->delete();

            DB::commit();

            $message = "Data pengeluaran '{$namaPengeluaran}' sebesar Rp " . number_format($jumlah, 0, ',', '.') . " berhasil dihapus dan modal usaha dikembalikan.";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'id_pengeluaran' => $id,
                        'modal_dikembalikan' => $jumlah,
                    ],
                ]);
            }

            return redirect()
                ->route('manajer.pengeluaran')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()
                ->route('manajer.pengeluaran')
                ->with('error', 'Terjadi kesalahan saat menghapus data pengeluaran.');
        }
    }
}
