<?php

namespace App\Http\Controllers\Manajer\Pendapatan;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendapatanStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'id_kategori' => ['nullable', 'string', 'exists:kategori_pendapatan,id_kategori'],
            'sumber_pendapatan' => ['required', 'string', 'max:100'],
            'jumlah_pendapatan' => ['required', 'numeric', 'min:0'],
            'tanggal_pendapatan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $pendapatan = new Pendapatan();
        $pendapatan->id_pendapatan = (string) Str::uuid();
        $pendapatan->id_kategori = $data['id_kategori'] ?? null;
        $pendapatan->sumber_pendapatan = $data['sumber_pendapatan'];
        $pendapatan->jumlah_pendapatan = $data['jumlah_pendapatan'];
        $pendapatan->tanggal_pendapatan = Carbon::parse($data['tanggal_pendapatan']);
        $pendapatan->keterangan = $data['keterangan'] ?? null;
        $pendapatan->id_manajer_input = $user?->id_user;

        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = 'pendapatan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('pendapatan', $filename, 'public');
            $pendapatan->foto_bukti = $filename;
        }

        $pendapatan->save();

        $message = 'Data pendapatan berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pendapatan' => $pendapatan->id_pendapatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan')
            ->with('success', $message);
    }
}
