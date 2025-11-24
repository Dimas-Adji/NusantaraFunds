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
                <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Form Verifikasi</h5>
            </div>
            <div class="card-body">
                <form id="verificationForm" method="POST" action="{{ route('admin.user-verification.update-status', $user) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" id="verificationStatusInput" value="">

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Role Pengguna Setelah Disetujui</label>
                            <select name="role" class="form-select">
                                @foreach ($availableRoles as $roleKey => $roleLabel)
                                    <option value="{{ $roleKey }}" {{ $user->role === $roleKey ? 'selected' : '' }}>{{ $roleLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Alasan Penolakan (jika ditolak)</label>
                            <textarea name="alasan_penolakan" class="form-control" rows="3" placeholder="Isi jika ingin menolak verifikasi"></textarea>
                            <div class="form-text">Wajib diisi jika memilih aksi tolak.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Pastikan data sudah benar sebelum menyetujui. Role akan langsung diterapkan ke akun user.
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-danger" id="btnReject">
                                <i class="fas fa-times me-1"></i> Tolak
                            </button>
                            <button type="button" class="btn btn-success" id="btnApprove">
                                <i class="fas fa-check me-1"></i> Setujui
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('verificationForm');
        const statusInput = document.getElementById('verificationStatusInput');
        const approveBtn = document.getElementById('btnApprove');
        const rejectBtn = document.getElementById('btnReject');
        const userName = @json($user->full_name);

        if (!form || !statusInput) {
            return;
        }

        if (approveBtn) {
            approveBtn.addEventListener('click', function () {
                const performApprove = function () {
                    statusInput.value = 'approved';
                    form.submit();
                };

                if (typeof window.showConfirm === 'function') {
                    window.showConfirm({
                        type: 'update',
                        title: 'Konfirmasi Setujui',
                        message: 'Setujui verifikasi akun <strong>' + userName + '</strong> dengan role yang dipilih?',
                        confirmLabel: 'Setujui',
                        onConfirm: performApprove,
                    });
                } else if (confirm('Setujui verifikasi akun ' + userName + ' dengan role yang dipilih?')) {
                    performApprove();
                }
            });
        }

        if (rejectBtn) {
            rejectBtn.addEventListener('click', function () {
                const alasanField = form.querySelector('textarea[name="alasan_penolakan"]');
                const alasanValue = alasanField ? alasanField.value.trim() : '';

                if (!alasanValue) {
                    if (typeof window.showNotification === 'function') {
                        window.showNotification('error', 'Error', 'Alasan penolakan wajib diisi sebelum menolak verifikasi.');
                    } else {
                        alert('Alasan penolakan wajib diisi sebelum menolak verifikasi.');
                    }

                    if (alasanField) {
                        alasanField.focus();
                    }

                    return;
                }

                const performReject = function () {
                    statusInput.value = 'rejected';
                    form.submit();
                };

                if (typeof window.showConfirm === 'function') {
                    window.showConfirm({
                        type: 'delete',
                        title: 'Konfirmasi Tolak Verifikasi',
                        message: 'Tolak verifikasi akun <strong>' + userName + '</strong>?<br>Pastikan alasan penolakan sudah diisi.',
                        confirmLabel: 'Tolak',
                        onConfirm: performReject,
                    });
                } else if (confirm('Tolak verifikasi akun ' + userName + '? Pastikan alasan penolakan sudah diisi.')) {
                    performReject();
                }
            });
        }
    });
</script>
@endpush
