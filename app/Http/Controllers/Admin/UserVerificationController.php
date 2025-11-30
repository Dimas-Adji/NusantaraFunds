<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserVerificationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');
        $role = $request->query('role');

        $query = User::query()
            ->where('is_deleted', false)
            ->when($status !== 'all', fn ($q) => $q->where('status_verifikasi', $status))
            ->when($role && $role !== 'all', fn ($q) => $q->where('role', $role))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('nama_depan', 'like', "%{$search}%")
                        ->orWhere('nama_belakang', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            });

        $users = $query
            ->orderBy('tanggal_daftar', 'desc')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::where('is_deleted', false)->count(),
            'pending' => User::where('is_deleted', false)->where('status_verifikasi', User::STATUS_PENDING)->count(),
            'approved' => User::where('is_deleted', false)->where('status_verifikasi', User::STATUS_APPROVED)->count(),
            'rejected' => User::where('is_deleted', false)->where('status_verifikasi', User::STATUS_REJECTED)->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('admin.user-verification.partials.table-rows', compact('users'))->render(),
                    'pagination' => (string) $users->links(),
                ],
            ]);
        }

        return view('admin.user-verification.index', [
            'users' => $users,
            'filters' => [
                'status' => $status,
                'role' => $role ?? 'all',
                'search' => $search,
            ],
            'stats' => $stats,
        ]);
    }

    public function show(User $user): View
    {
        if ($user->is_deleted) {
            abort(404);
        }

        $availableRoles = [
            User::ROLE_ADMIN => 'Admin',
            User::ROLE_OWNER => 'Owner',
            User::ROLE_MANAJER => 'Manajer',
            User::ROLE_KASIR => 'Kasir',
        ];

        return view('admin.user-verification.show', [
            'user' => $user,
            'availableRoles' => $availableRoles,
        ]);
    }

    public function directReject(Request $request, User $user): RedirectResponse
    {
        if ($user->is_deleted) {
            return back()->withErrors(['status' => __('User tidak ditemukan atau sudah dihapus.')]);
        }

        if ($user->status_verifikasi !== User::STATUS_PENDING) {
            return back()->withErrors(['status' => __('Hanya user dengan status pending yang bisa ditolak.')]);
        }

        $alasanPenolakan = $request->query('alasan_penolakan');
        if (!$alasanPenolakan) {
            return back()->withErrors(['status' => __('Alasan penolakan wajib diisi.')]);
        }

        // Direct reject without verification
        $user->status_verifikasi = User::STATUS_REJECTED;
        $user->alasan_penolakan = $alasanPenolakan;
        $user->tanggal_verifikasi = now();
        $user->id_admin_verifikasi = auth()->id();

        $user->save();

        $message = __('Akun :name berhasil ditolak.', ['name' => $user->full_name]);
        $subject = 'Akun Anda tidak disetujui';
        $body = 'Halo ' . $user->full_name . ",\n\nMohon maaf, akun Anda di NusantaraFunds tidak disetujui oleh admin.\nAlasan: " . $user->alasan_penolakan . "\n\nJika Anda merasa ini keliru, silakan hubungi admin.";

        Mail::raw($body, function ($mail) use ($user, $subject): void {
            $mail->to($user->email, $user->full_name)
                ->subject($subject);
        });

        return redirect()
            ->route('admin.user-verification.show', $user)
            ->with('verification_result', User::STATUS_REJECTED)
            ->with('success', $message);
    }

    public function directApprove(Request $request, User $user): RedirectResponse
    {
        if ($user->is_deleted) {
            return back()->withErrors(['status' => __('User tidak ditemukan atau sudah dihapus.')]);
        }

        if ($user->status_verifikasi !== User::STATUS_PENDING) {
            return back()->withErrors(['status' => __('Hanya user dengan status pending yang bisa disetujui.')]);
        }

        $role = $request->query('role');
        if (!$role || !in_array($role, [User::ROLE_ADMIN, User::ROLE_OWNER, User::ROLE_MANAJER, User::ROLE_KASIR])) {
            return back()->withErrors(['status' => __('Role tidak valid.')]);
        }

        // Direct approve without verification
        $user->role = $role;
        $user->status_verifikasi = User::STATUS_APPROVED;
        $user->alasan_penolakan = null;
        $user->tanggal_verifikasi = now();
        $user->id_admin_verifikasi = auth()->id();

        if (is_null($user->email_verified_at)) {
            $user->email_verified_at = now();
        }

        $user->save();

        $message = __('Akun :name berhasil disetujui.', ['name' => $user->full_name]);
        $subject = 'Akun Anda telah disetujui';
        $body = 'Halo ' . $user->full_name . ",\n\nAkun Anda di NusantaraFunds telah disetujui oleh admin. Anda sudah dapat mengakses dashboard sesuai role Anda.\n\nTerima kasih.";

        Mail::raw($body, function ($mail) use ($user, $subject): void {
            $mail->to($user->email, $user->full_name)
                ->subject($subject);
        });

        return redirect()
            ->route('admin.user-verification.show', $user)
            ->with('verification_result', User::STATUS_APPROVED)
            ->with('success', $message);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->is_deleted) {
            return back()->withErrors(['status' => __('User tidak ditemukan atau sudah dihapus.')]);
        }

        if ($user->status_verifikasi !== User::STATUS_PENDING) {
            return back()->withErrors(['status' => __('Hanya user dengan status pending yang bisa diverifikasi.')]);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in([User::STATUS_APPROVED, User::STATUS_REJECTED])],
            'alasan_penolakan' => ['nullable', 'string', 'max:500', 'required_if:status,' . User::STATUS_REJECTED],
            'role' => ['nullable', Rule::in([User::ROLE_ADMIN, User::ROLE_OWNER, User::ROLE_MANAJER, User::ROLE_KASIR])],
        ]);

        if (isset($validated['role']) && $validated['role']) {
            $user->role = $validated['role'];
        }

        $user->status_verifikasi = $validated['status'];
        $user->alasan_penolakan = $validated['status'] === User::STATUS_REJECTED
            ? $validated['alasan_penolakan']
            : null;
        $user->tanggal_verifikasi = now();
        $user->id_admin_verifikasi = auth()->id();

        if ($validated['status'] === User::STATUS_APPROVED && is_null($user->email_verified_at)) {
            $user->email_verified_at = now();
        }

        $user->save();

        $message = $validated['status'] === User::STATUS_APPROVED
            ? __('Akun :name berhasil disetujui.', ['name' => $user->full_name])
            : __('Akun :name berhasil ditolak.', ['name' => $user->full_name]);

        $subject = $validated['status'] === User::STATUS_APPROVED
            ? 'Akun Anda telah disetujui'
            : 'Akun Anda tidak disetujui';

        $body = $validated['status'] === User::STATUS_APPROVED
            ? 'Halo ' . $user->full_name . ",\n\nAkun Anda di NusantaraFunds telah disetujui oleh admin. Anda sudah dapat mengakses dashboard sesuai role Anda.\n\nTerima kasih."
            : 'Halo ' . $user->full_name . ",\n\nMohon maaf, akun Anda di NusantaraFunds tidak disetujui oleh admin." . ($user->alasan_penolakan ? "\nAlasan: " . $user->alasan_penolakan : '') . "\n\nJika Anda merasa ini keliru, silakan hubungi admin.";

        Mail::raw($body, function ($mail) use ($user, $subject): void {
            $mail->to($user->email, $user->full_name)
                ->subject($subject);
        });

        return redirect()
            ->route('admin.user-verification.show', $user)
            ->with('verification_result', $validated['status'])
            ->with('success', $message);
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is_deleted) {
            return back()->with('status', __('User sudah dihapus.'));
        }

        // Soft delete: tandai user sebagai terhapus tanpa menghapus relasi data yang sudah ada
        $user->is_deleted = true;
        $user->save();

        return back()->with('status', __('User berhasil dihapus.'));
    }
}
