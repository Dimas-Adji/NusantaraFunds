<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->redirectToDashboard($request->user());
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return $this->redirectToDashboard($request->user());
    }

    private function redirectToDashboard($user): RedirectResponse
    {
        $dashboardRoute = match($user->role) {
            'admin' => 'admin.dashboard',
            'owner' => 'owner.dashboard', 
            'manajer' => 'manajer.dashboard',
            'kasir' => 'kasir.dashboard',
            default => 'admin.dashboard'
        };

        return redirect()->intended(route($dashboardRoute).'?verified=1');
    }
}
