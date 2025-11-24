<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        return view('settings.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'nama_depan' => ['required', 'string', 'max:255'],
            'nama_belakang' => ['nullable', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'min:3', 'max:50',
                Rule::unique('user', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:512'], // ~500KB
        ]);

        // Handle photo upload
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $path = $file->store('profile', 'public');

            // Delete old if exists and not default
            if (!empty($user->foto_profil) && Storage::disk('public')->exists('profile/' . $user->foto_profil)) {
                Storage::disk('public')->delete('profile/' . $user->foto_profil);
            }

            $validated['foto_profil'] = basename($path);
        }

        $user->fill([
            'nama_depan' => $validated['nama_depan'],
            'nama_belakang' => $validated['nama_belakang'] ?? null,
            'username' => $validated['username'],
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
        ]);

        if (isset($validated['foto_profil'])) {
            $user->foto_profil = $validated['foto_profil'];
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui',
                'data' => [
                    'full_name' => $user->full_name,
                    'nama_depan' => $user->nama_depan,
                    'nama_belakang' => $user->nama_belakang,
                    'username' => $user->username,
                    'no_hp' => $user->no_hp,
                    'alamat' => $user->alamat,
                    'foto_profil_url' => $user->foto_profil_url,
                ],
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            $message = 'Password saat ini salah';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'errors' => [
                        'current_password' => [$message],
                    ],
                ], 422);
            }

            return back()->withErrors(['current_password' => $message])->with('password_open', true);
        }

        $user->password = Hash::make($data['new_password']);
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diperbarui',
            ]);
        }

        return back()->with('success', 'Password berhasil diperbarui')->with('password_open', false);
    }
}
