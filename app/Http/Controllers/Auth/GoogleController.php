<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        session()->forget('google_register');

        return Socialite::driver('google')->redirect();
    }

    public function redirectForRegister(): RedirectResponse
    {
        session(['google_register' => true]);

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->with('global_error', 'Gagal menghubungkan ke Google. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();

        if (!$email) {
            return redirect()->route('login')->with('global_error', 'Akun Google tidak memiliki email yang valid.');
        }

        $isRegisterFlow = (bool) session()->pull('google_register', false);

        $user = User::where('email', $email)->first();

        if (!$user) {
            if (! $isRegisterFlow) {
                return redirect()->route('login')->with('global_error', 'Email Google kamu belum terdaftar di sistem. Silakan daftar manual dengan email yang sama.');
            }

            session(['google_profile' => [
                'google_id' => $googleUser->getId(),
                'email' => $email,
                'nama_depan' => $googleUser->user['given_name'] ?? $googleUser->getName(),
                'nama_belakang' => $googleUser->user['family_name'] ?? null,
            ]]);

            return redirect()->route('google.complete-profile');
        }

        // Optional: simpan google_id jika belum ada
        if (empty($user->google_id)) {
            $user->google_id = $googleUser->getId();
        }

        // Jika user sudah di-approve, anggap email sudah terverifikasi
        if ($user->status_verifikasi === User::STATUS_APPROVED && is_null($user->email_verified_at)) {
            $user->email_verified_at = now();
        }

        $user->save();

        Auth::login($user, true);

        // Add login success message
        $roleName = match($user->role) {
            'admin' => 'Administrator',
            'owner' => 'Owner',
            'manajer' => 'Manajer',
            'kasir' => 'Kasir',
            default => 'User',
        };
        
        session()->flash('login_success', "Selamat datang kembali, {$user->nama_depan}! Anda berhasil masuk sebagai {$roleName} melalui Google.");

        // Debug: Log user role and redirect route
        \Log::info('Google Login Debug', [
            'user_id' => $user->id_user,
            'user_role' => $user->role,
            'dashboard_route' => $this->dashboardRouteFor($user->role),
        ]);

        // Redirect directly to role-based dashboard instead of using intended()
        // Middleware will handle redirect to pending approval if not approved
        return redirect($this->dashboardRouteFor($user->role));
    }

    public function showCompleteProfileForm(Request $request): View|RedirectResponse
    {
        $profile = $request->session()->get('google_profile');

        if (! $profile) {
            return redirect()->route('register')->with('global_error', 'Sesi pendaftaran Google sudah kedaluwarsa. Silakan coba lagi.');
        }

        return view('auth.google-complete-profile', [
            'googleProfile' => $profile,
        ]);
    }

    public function storeFromGoogle(Request $request): RedirectResponse
    {
        $profile = $request->session()->get('google_profile');

        if (! $profile) {
            return redirect()->route('register')->with('global_error', 'Sesi pendaftaran Google sudah kedaluwarsa. Silakan coba lagi.');
        }

        $rules = [
            'nama_depan' => ['required', 'string', 'max:50'],
            'nama_belakang' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_OWNER, User::ROLE_MANAJER, User::ROLE_KASIR])],
            'alamat' => ['nullable', 'string'],
        ];

        $validated = $request->validate($rules);

        $email = $profile['email'];

        if (User::where('email', $email)->exists()) {
            return redirect()->route('login')->with('global_error', 'Email Google kamu sudah terdaftar. Silakan login dengan Google.');
        }

        // Generate username otomatis dari email
        $emailUsername = explode('@', $email)[0];
        $baseUsername = preg_replace('/[^a-zA-Z0-9_]/', '', $emailUsername);
        $username = $baseUsername;
        $counter = 1;

        // Pastikan username unik
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . '_' . $counter;
            $counter++;
        }

        $attributes = [
            'id_user' => User::generateUserId($validated['role']),
            'nama_depan' => $validated['nama_depan'] ?? $profile['nama_depan'],
            'nama_belakang' => $validated['nama_belakang'] ?? ($profile['nama_belakang'] ?? null),
            'no_hp' => $validated['no_hp'] ?? null,
            'email' => $email,
            'username' => $username,
            'role' => $validated['role'],
            'status_verifikasi' => User::STATUS_PENDING,
            'alamat' => $validated['alamat'] ?? null,
            'tanggal_daftar' => now(),
            'google_id' => $profile['google_id'],
        ];

        // Buat password acak agar field password di database terisi,
        // tetapi user tidak perlu mengingat/menggunakannya karena login lewat Google.
        $attributes['password'] = Hash::make(Str::random(40));

        $user = User::create($attributes);

        $request->session()->forget('google_profile');

        Mail::raw(
            'Terima kasih telah mendaftar di NusantaraFunds menggunakan akun Google. Akun Anda sedang menunggu persetujuan admin.',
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

    protected function dashboardRouteFor(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'owner' => route('owner.dashboard'),
            'manajer' => route('manajer.dashboard'),
            'kasir' => route('kasir.dashboard'),
            default => route('admin.dashboard'),
        };
    }
}
