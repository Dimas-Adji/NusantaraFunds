@extends('layouts.dashboard')

@section('title', 'Tambah User Profit Share')

@php($activePage = 'user profit share')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Tambah Profit Share</h1>
                <p class="text-muted mb-0">Tambahkan pembagian profit untuk user owner atau manajer</p>
            </div>
            <div>
                <a href="{{ route('manajer.user-profit-share.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Form Tambah Profit Share
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('manajer.user-profit-share.store') }}" id="profitShareCreateForm">
                    @csrf
                    
                    <div class="row">
                        <!-- Pilih User -->
                        <div class="col-md-6 mb-4">
                            <label for="user_id" class="form-label fw-semibold">
                                <i class="fas fa-user me-2"></i>Pilih User
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg border-primary" 
                                    id="user_id" name="user_id" required>
                                <option value="">-- Pilih User --</option>
                                @forelse($availableUsers as $user)
                                    <option value="{{ $user->id_user }}" data-role="{{ $user->role }}" data-email="{{ $user->email }}">
                                        {{ $user->nama ?? $user->username }} ({{ ucfirst($user->role) }})
                                    </option>
                                @empty
                                    <option value="" disabled>Tidak ada user tersedia</option>
                                @endforelse
                            </select>
                            @error('user_id')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Hanya user dengan role Owner atau Manajer yang tersedia
                            </small>
                        </div>

                        <!-- Persentase Pembagian -->
                        <div class="col-md-6 mb-4">
                            <label for="persen" class="form-label fw-semibold">
                                <i class="fas fa-percentage me-2"></i>Persentase Pembagian
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <input type="number" 
                                       class="form-control border-primary" 
                                       id="persen" 
                                       name="persen" 
                                       step="0.01" 
                                       min="0" 
                                       max="100" 
                                       placeholder="0.00"
                                       required>
                                <span class="input-group-text bg-primary text-white">%</span>
                            </div>
                            @error('persen')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Total persentase per role tidak boleh melebihi 100%
                            </small>
                        </div>

                        <!-- Status Aktif -->
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-toggle-on me-2"></i>Status Aktif
                            </label>
                            <div class="form-check form-switch form-check-lg">
                                <input type="hidden" name="aktif" value="0">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="aktif" 
                                       name="aktif" 
                                       value="1"
                                       checked>
                                <label class="form-check-label" for="aktif">
                                    <span class="fw-semibold">Aktif</span>
                                    <small class="text-muted d-block">Profit share akan digunakan dalam pembagian</small>
                                </label>
                            </div>
                        </div>

                        <!-- Info User yang Dipilih -->
                        <div class="col-md-6 mb-4" id="userInfo" style="display: none;">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-user-circle me-2"></i>Info User
                            </label>
                            <div class="alert alert-info border-0 bg-light">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-light rounded-circle p-3">
                                            <i class="fas fa-user fs-4 text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1" id="selectedUserName">-</h6>
                                        <p class="mb-0">
                                            <span class="badge bg-primary" id="selectedUserRole">-</span>
                                            <span class="text-muted ms-2" id="selectedUserEmail">-</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Cards -->
                        @if($totalOwner > 0 || $totalManajer > 0)
                        <div class="col-12 mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-chart-pie me-2"></i>Summary Persentase Saat Ini
                            </label>
                            <div class="row g-3">
                                @if($totalOwner > 0)
                                <div class="col-md-6">
                                    <div class="card border-primary">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <h6 class="card-title mb-1">Total Owner</h6>
                                                    <h4 class="text-primary mb-0">{{ number_format($totalPersentaseOwner, 2) }}%</h4>
                                                    <small class="text-muted">{{ $totalOwner }} user</small>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-crown text-primary fs-3"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @if($totalManajer > 0)
                                <div class="col-md-6">
                                    <div class="card border-success">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <h6 class="card-title mb-1">Total Manajer</h6>
                                                    <h4 class="text-success mb-0">{{ number_format($totalPersentaseManajer, 2) }}%</h4>
                                                    <small class="text-muted">{{ $totalManajer }} user</small>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-user-tie text-success fs-3"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Warning Message -->
                        <div class="col-12 mb-4">
                            <div class="alert alert-warning border-0 bg-warning bg-opacity-10">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle text-warning fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="alert-heading mb-1">Perhatian!</h6>
                                        <p class="mb-0 small">
                                            Pastikan total persentase untuk setiap role (Owner/Manajer) tidak melebihi 100%. 
                                            Sistem akan melakukan validasi sebelum menyimpan data.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <div>
                                    <a href="{{ route('manajer.user-profit-share.index') }}" class="btn btn-outline-secondary btn-lg">
                                        <i class="fas fa-times me-2"></i>Batal
                                    </a>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save me-2"></i>Simpan Profit Share
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<!-- Form with confirmation modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profitShareCreateForm');
    
    if (!form) {
        return;
    }

    form.addEventListener('submit', function(e) {
        if (form.dataset.confirmed === 'true') {
            return;
        }

        e.preventDefault();

        const userSelect = document.getElementById('user_id');
        const persenInput = document.getElementById('persen');
        const aktifInput = document.getElementById('aktif');

        const selectedOption = userSelect.options[userSelect.selectedIndex];
        const userName = selectedOption ? selectedOption.text.split(' (')[0] : '-';
        const userRole = selectedOption ? selectedOption.getAttribute('data-role') : '-';
        const persenValue = persenInput ? (persenInput.value || '0') : '0';
        const aktifStatus = aktifInput ? (aktifInput.checked ? 'Aktif' : 'Tidak Aktif') : 'Tidak Aktif';

        const messageLines = [
            'Apakah Anda yakin ingin menambahkan profit share berikut?',
            '',
            'User : ' + userName + ' (' + userRole.charAt(0).toUpperCase() + userRole.slice(1) + ')',
            'Persentase : ' + persenValue + '%',
            'Status : ' + aktifStatus,
        ];

        const doSubmit = function() {
            form.dataset.confirmed = 'true';
            form.submit();
        };

        if (typeof window.showConfirm === 'function') {
            window.showConfirm({
                type: 'create',
                title: 'Konfirmasi Tambah Profit Share',
                message: messageLines.join('\n'),
                confirmLabel: 'Simpan',
                onConfirm: doSubmit,
            });
        } else {
            if (confirm('Apakah Anda yakin ingin menambahkan profit share ini?')) {
                doSubmit();
            }
        }
    });
});

// Show user info when selected
document.getElementById('user_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const userInfoDiv = document.getElementById('userInfo');
    
    if (this.value) {
        // Show user info
        const userName = selectedOption.text.split(' (')[0];
        const userRole = selectedOption.getAttribute('data-role');
        const userEmail = selectedOption.getAttribute('data-email') || 'Email tidak tersedia';
        
        document.getElementById('selectedUserName').textContent = userName;
        document.getElementById('selectedUserRole').textContent = userRole.charAt(0).toUpperCase() + userRole.slice(1);
        document.getElementById('selectedUserRole').className = 'badge bg-' + (userRole === 'owner' ? 'primary' : 'success');
        document.getElementById('selectedUserEmail').textContent = userEmail;
        
        userInfoDiv.style.display = 'block';
        
        // Update icon based on role
        const iconElement = userInfoDiv.querySelector('.fa-user');
        if (iconElement) {
            iconElement.className = userRole === 'owner' ? 'fas fa-crown fs-4 text-primary' : 'fas fa-user-tie fs-4 text-success';
        }
    } else {
        userInfoDiv.style.display = 'none';
    }
});
</script>
@endpush
