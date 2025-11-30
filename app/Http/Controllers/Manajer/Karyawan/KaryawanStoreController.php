<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KaryawanStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:15'],
            'email' => ['required', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'id_jabatan' => ['required', 'string', 'exists:jabatan,id_jabatan'],
            'status_aktif' => ['nullable'],
            'foto_profil' => ['nullable', 'image', 'max:5120'],
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);

        $user = $request->user();

        $karyawan = new Karyawan();
        $karyawan->id_karyawan = 'KRY' . Carbon::now()->format('YmdHis') . random_int(100, 999);
        $karyawan->nama = $data['nama'];
        $karyawan->no_hp = $data['no_hp'];
        $karyawan->email = $data['email'];
        $karyawan->alamat = $data['alamat'] ?? null;
        $karyawan->id_jabatan = $data['id_jabatan'];
        $karyawan->status_aktif = $request->boolean('status_aktif');
        $karyawan->id_manajer_input = $user?->id_user;
        $karyawan->tanggal_bergabung = Carbon::now();
        $karyawan->created_at = Carbon::now();
        $karyawan->update_at = Carbon::now();

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $filename = 'karyawan_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('karyawan', $filename, 'public');
            $karyawan->poto_profile = $filename;
        }

        $karyawan->save();

        $message = 'Data karyawan berhasil ditambahkan.';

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
