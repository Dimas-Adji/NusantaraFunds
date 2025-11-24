<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengeluaranUpdateController extends Controller
{
    public function __invoke(Request $request, Pengeluaran $pengeluaran): RedirectResponse|JsonResponse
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

        $pengeluaran->id_kategori = $data['id_kategori'];
        $pengeluaran->nama_pengeluaran = $data['nama_pengeluaran'];
        $pengeluaran->jumlah = $data['jumlah'];
        $pengeluaran->tanggal = Carbon::parse($data['tanggal']);
        $pengeluaran->tanggal_terjadi = $pengeluaran->tanggal;
        $pengeluaran->keterangan = $data['keterangan'] ?? null;
        $pengeluaran->id_manajer_update = $user?->id_user;

        if ($request->hasFile('foto_bukti')) {
            if ($pengeluaran->foto_bukti) {
                Storage::disk('public')->delete('pengeluaran/' . $pengeluaran->foto_bukti);
            }

            $file = $request->file('foto_bukti');
            $filename = 'pengeluaran_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('pengeluaran', $filename, 'public');
            $pengeluaran->foto_bukti = $filename;
        }

        $pengeluaran->save();

        $pengeluaran->load(['kategori', 'manajerInput']);

        $message = 'Data pengeluaran berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pengeluaran' => $pengeluaran->id_pengeluaran,
                    'tanggal_display' => optional($pengeluaran->tanggal)->locale('id')->translatedFormat('l, d M Y H:i'),
                    'tanggal_raw' => optional($pengeluaran->tanggal)->format('Y-m-d\\TH:i'),
                    'nama_pengeluaran' => $pengeluaran->nama_pengeluaran,
                    'kategori_id' => $pengeluaran->id_kategori,
                    'kategori_nama' => optional($pengeluaran->kategori)->nama_kategori,
                    'jumlah' => $pengeluaran->jumlah,
                    'jumlah_display' => 'Rp ' . number_format($pengeluaran->jumlah, 0, ',', '.'),
                    'keterangan' => $pengeluaran->keterangan,
                    'input_by' => optional($pengeluaran->manajerInput)->full_name,
                    'foto_bukti_url' => $pengeluaran->foto_bukti_url,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran')
            ->with('success', $message);
    }
}
