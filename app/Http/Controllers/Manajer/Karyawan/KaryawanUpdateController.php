<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KaryawanUpdateController extends Controller
{
    public function __invoke(Request $request, Karyawan $karyawan): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'id_jabatan' => ['required', 'string', 'exists:jabatan,id_jabatan'],
            'status_aktif' => ['nullable'],
            'foto_profil' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $karyawan->nama = $data['nama'];
        $karyawan->no_hp = $data['no_hp'] ?? null;
        $karyawan->email = $data['email'] ?? null;
        $karyawan->alamat = $data['alamat'] ?? null;
        $karyawan->id_jabatan = $data['id_jabatan'];
        $karyawan->status_aktif = $request->boolean('status_aktif');
        $karyawan->id_manajer_update = $user?->id_user;
        $karyawan->update_at = Carbon::now();

        if ($request->hasFile('foto_profil')) {
            if ($karyawan->poto_profile && Storage::disk('public')->exists('karyawan/' . $karyawan->poto_profile)) {
                Storage::disk('public')->delete('karyawan/' . $karyawan->poto_profile);
            }

            $file = $request->file('foto_profil');
            $filename = 'karyawan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('karyawan', $filename, 'public');
            $karyawan->poto_profile = $filename;
        }

        $karyawan->save();

        $message = 'Data karyawan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_karyawan' => $karyawan->id_karyawan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan')
            ->with('success', $message);
    }
}
