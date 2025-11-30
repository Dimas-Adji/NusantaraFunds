<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.login', ['activeTab' => 'register']);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi data registrasi
        $rules = [
            'nama_depan' => ['required', 'string', 'max:50'],
            'nama_belakang' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:100', 'unique:user,email'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_]{5,20}$/', 'unique:user,username'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_OWNER, User::ROLE_MANAJER, User::ROLE_KASIR])],
            'alamat' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        $validated = $request->validate($rules, [
            'username.regex' => 'Username harus 5-20 karakter dan hanya boleh huruf, angka, serta underscore.',
        ]);

        $attributes = [
            'id_user' => User::generateUserId($validated['role']),
            'nama_depan' => $validated['nama_depan'],
            'nama_belakang' => $validated['nama_belakang'] ?? null,
            'no_hp' => $validated['no_hp'] ?? '',
            'email' => $validated['email'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'status_verifikasi' => User::STATUS_PENDING,
            'alamat' => $validated['alamat'],
            'tanggal_daftar' => now(),
        ];

        $attributes['password'] = Hash::make($validated['password']);

        $user = User::create($attributes);

        Mail::raw(
            'Terima kasih telah mendaftar di NusantaraFunds. Akun Anda sedang menunggu persetujuan admin.',
            function ($message) use ($user): void {
                $message->to($user->email, $user->full_name)
                    ->subject('Pendaftaran Berhasil - Menunggu Persetujuan Admin');
            }
        );

        return redirect()->route('login')->with('registration_success', [
            'id' => $user->id_user,
            'name' => $user->nama_depan,
        ]);
    }
}
