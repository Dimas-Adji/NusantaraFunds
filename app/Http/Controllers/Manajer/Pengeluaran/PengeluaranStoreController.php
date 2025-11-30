<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Services\ModalService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengeluaranStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'string', 'exists:kategori_pengeluaran,id_kategori'],
            'nama_pengeluaran' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $pengeluaran = new Pengeluaran();
        $pengeluaran->id_pengeluaran = (string) Str::uuid();
        $pengeluaran->id_kategori = $data['id_kategori'];
        $pengeluaran->nama_pengeluaran = $data['nama_pengeluaran'];
        $pengeluaran->jumlah = $data['jumlah'];
        $pengeluaran->tanggal = Carbon::parse($data['tanggal']);
        $pengeluaran->tanggal_terjadi = $pengeluaran->tanggal;
        $pengeluaran->keterangan = $data['keterangan'] ?? null;
        $pengeluaran->id_manajer_input = $user?->id_user;

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = 'pengeluaran_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('pengeluaran', $filename, 'public');
            $pengeluaran->foto_bukti = $filename;
        }

        $pengeluaran->save();

        // Tambahkan modal transaksi setelah pengeluaran tersimpan
        $jumlah = (float) $data['jumlah'];
        if ($jumlah > 0) {
            $ok = ModalService::tambahKeluar(
                'pengeluaran',
                $jumlah,
                $data['nama_pengeluaran'],
                ['id_pengeluaran' => $pengeluaran->id_pengeluaran],
                $user?->id_user,
            );

            if (! $ok) {
                // Hapus pengeluaran yang sudah dibuat jika modal tidak cukup
                $pengeluaran->delete();
                
                $errorMessage = 'Modal tidak cukup untuk melakukan pengeluaran ini.';

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage,
                    ], 422);
                }

                return back()
                    ->withInput()
                    ->with('error', $errorMessage);
            }
        }

        $message = 'Data pengeluaran berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pengeluaran' => $pengeluaran->id_pengeluaran,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran')
            ->with('success', $message);
    }
}
