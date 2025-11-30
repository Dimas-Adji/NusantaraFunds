@php
    $activePage = 'verifikasi user';
    $bodyClass = 'admin-dashboard user-verification-detail';
@endphp
@extends('layouts.dashboard')

@section('title', 'Detail Verifikasi Pengguna')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h4 mb-1">Detail Pengguna</h1>
                <p class="text-muted mb-0">Tinjau data pengguna dan tentukan hasil verifikasi.</p>
            </div>
            <a href="{{ route('admin.user-verification.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke daftar
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <img src="{{ $user->foto_profil_url }}" alt="Foto profil" class="rounded-circle mb-3" style="width: 96px; height: 96px; object-fit: cover;">
                    <h5 class="mb-0">{{ $user->full_name }}</h5>
                    <div class="text-muted mb-2">{{ $user->username }}</div>
                    <div class="mb-2">
                        <span class="badge bg-info text-uppercase">{{ $user->role }}</span>
                    </div>
                    <div>
                        <span class="badge status-badge {{ $user->status_verifikasi }}">
                            {{ ucfirst($user->status_verifikasi) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="mb-3">Informasi Akun</h5>
                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">Email</div>
                        <div class="col-sm-8">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">No. HP</div>
                        <div class="col-sm-8">{{ $user->no_hp }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">Alamat</div>
                        <div class="col-sm-8">{{ $user->alamat ?: '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">Tanggal Daftar</div>
                        <div class="col-sm-8">
                            {{ optional($user->tanggal_daftar)->format('d M Y H:i') ?: '-' }}
                        </div>
                    </div>
                    @if ($user->status_verifikasi !== \App\Models\User::STATUS_PENDING)
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Verifikasi</div>
                            <div class="col-sm-8">
                                {{ optional($user->tanggal_verifikasi)->format('d M Y H:i') ?: '-' }}
                            </div>
                        </div>
                        @if ($user->status_verifikasi === \App\Models\User::STATUS_REJECTED && $user->alasan_penolakan)
                            <div class="row mb-2">
                                <div class="col-sm-4 text-muted">Alasan Penolakan</div>
                                <div class="col-sm-8">{{ $user->alasan_penolakan }}</div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($user->status_verifikasi === \App\Models\User::STATUS_PENDING)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Setujui Pengguna</label>
                        <div class="d-flex gap-2">
                            <select id="roleSelect" class="form-select" required>
                                @foreach ($availableRoles as $roleKey => $roleLabel)
                                    <option value="{{ $roleKey }}" {{ $user->role === $roleKey ? 'selected' : '' }}>{{ $roleLabel }}</option>
                                @endforeach
                            </select>
                            <a href="#" onclick="approveUser()" class="btn btn-outline-success">
                                <i class="fas fa-check me-1"></i> Setujui
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tolak Pengguna</label>
                        <div class="d-flex gap-2">
                            <input type="text" id="rejectReason" class="form-control" placeholder="Alasan penolakan" required>
                            <a href="#" onclick="rejectUser()" class="btn btn-outline-danger">
                                <i class="fas fa-times me-1"></i> Tolak
                            </a>
                        </div>
                    </div>
                </div>
                <div class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    User akan langsung disetujui/ditolak. Email notifikasi akan dikirim otomatis.
                </div>
            </div>
        </div>
    @endif
</div>

<style>
/* Custom styles untuk halaman verifikasi user */
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check for Laravel session success
    const successMessage = '{{ session("success") }}';
    const verificationResult = '{{ session("verification_result") }}';
    
    if (successMessage && successMessage !== '' && verificationResult && verificationResult !== '') {
        // Use global notification system
        if (typeof window.showNotification === 'function') {
            setTimeout(() => {
                window.showNotification('success', 
                    verificationResult === 'approved' ? '✅ Akun Disetujui' : '❌ Akun Ditolak', 
                    successMessage
                );
            }, 500);
        }
    }
});

function approveUser() {
    const role = document.getElementById('roleSelect').value;
    if (!role) {
        if (typeof window.showNotification === 'function') {
            window.showNotification('error', 'Error', 'Pilih role terlebih dahulu');
        } else {
            alert('Pilih role terlebih dahulu');
        }
        return;
    }
    
    const roleText = document.getElementById('roleSelect').options[document.getElementById('roleSelect').selectedIndex].text;
    const userName = '{{ $user->full_name }}';
    
    // Use global confirmation modal
    if (typeof window.showConfirm === 'function') {
        window.showConfirm({
            type: 'update',
            title: 'Konfirmasi Setuju',
            message: `Apakah Anda yakin ingin <strong>menyetujui</strong> akun <strong>${userName}</strong> dengan role <strong>${roleText}</strong>?<br><br>User akan langsung dapat mengakses dashboard sesuai role yang dipilih.`,
            confirmLabel: 'Ya, Setujui',
            onConfirm: function() {
                performApprove(role);
            }
        });
    } else {
        // Fallback to native confirm
        if (confirm(`Setujui akun ${userName} dengan role ${roleText}?`)) {
            performApprove(role);
        }
    }
}

function rejectUser() {
    const reason = document.getElementById('rejectReason').value.trim();
    if (!reason) {
        if (typeof window.showNotification === 'function') {
            window.showNotification('error', 'Error', 'Isi alasan penolakan terlebih dahulu');
        } else {
            alert('Isi alasan penolakan terlebih dahulu');
        }
        return;
    }
    
    const userName = '{{ $user->full_name }}';
    
    // Use global confirmation modal
    if (typeof window.showConfirm === 'function') {
        window.showConfirm({
            type: 'delete',
            title: 'Konfirmasi Tolak',
            message: `Apakah Anda yakin ingin <strong>menolak</strong> akun <strong>${userName}</strong>?<br><br><strong>Alasan:</strong> ${reason}<br><br>User tidak akan dapat mengakses sistem.`,
            confirmLabel: 'Ya, Tolak',
            onConfirm: function() {
                performReject(reason);
            }
        });
    } else {
        // Fallback to native confirm
        if (confirm(`Tolak akun ${userName} dengan alasan: ${reason}?`)) {
            performReject(reason);
        }
    }
}

function performApprove(role) {
    // Show loading notification
    if (typeof window.showNotification === 'function') {
        window.showNotification('info', 'Memproses...', 'Sedang menyetujui akun pengguna...');
    }
    
    // Redirect immediately
    window.location.href = '{{ route("admin.user-verification.direct-approve", $user) }}?role=' + encodeURIComponent(role);
}

function performReject(reason) {
    // Show loading notification
    if (typeof window.showNotification === 'function') {
        window.showNotification('info', 'Memproses...', 'Sedang menolak akun pengguna...');
    }
    
    // Redirect immediately
    window.location.href = '{{ route("admin.user-verification.direct-reject", $user) }}?alasan_penolakan=' + encodeURIComponent(reason);
}
</script>
@endpush
