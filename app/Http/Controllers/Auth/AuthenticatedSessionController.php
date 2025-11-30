<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Cegah login username+password untuk akun yang memiliki google_id
        $username = $request->input('username');
        $user = \App\Models\User::where('username', $username)->first();

        if ($user && !is_null($user->google_id)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'username' => 'Akun ini hanya bisa login dengan Google. Silakan gunakan tombol "Login dengan Google".',
            ]);
        }

        $request->authenticate();

        $request->session()->regenerate();

        // Get authenticated user and redirect to role-based dashboard
        $user = Auth::user();
        
        // Add login success message
        $roleName = match($user->role) {
            'admin' => 'Administrator',
            'owner' => 'Owner',
            'manajer' => 'Manajer',
            'kasir' => 'Kasir',
            default => 'User',
        };
        
        session()->flash('login_success', "Selamat datang kembali, {$user->nama_depan}! Anda berhasil masuk sebagai {$roleName}.");
        
        // Debug: Log user role and redirect route
        \Log::info('Regular Login Debug', [
            'user_id' => $user->id_user,
            'user_role' => $user->role,
            'dashboard_route' => $this->dashboardRouteFor($user->role),
        ]);
        
        return redirect($this->dashboardRouteFor($user->role));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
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
