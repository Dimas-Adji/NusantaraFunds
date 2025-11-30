@extends('layouts.dashboard')

@section('title', 'User Profit Share')

@php($activePage = 'user profit share')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan pada input.
                <ul class="mb-0 mt-1 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Owner</h6>
                            <i class="fas fa-crown text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <span id="totalOwnerValue">{{ $totalOwner }}</span>
                        </h3>
                        <small class="text-muted">User owner</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Manajer</h6>
                            <i class="fas fa-user-tie text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="totalManajerValue">{{ $totalManajer }}</h3>
                        <small class="text-muted">User manajer</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">% Owner</h6>
                            <i class="fas fa-percentage text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <span id="persentaseOwnerValue">{{ number_format($totalPersentaseOwner, 2) }}%</span>
                        </h3>
                        <small class="text-muted">Total persentase</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">% Manajer</h6>
                            <i class="fas fa-chart-pie text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="persentaseManajerValue">{{ number_format($totalPersentaseManajer, 2) }}%</h3>
                        <small class="text-muted">Total persentase</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-handshake me-2"></i>Data User Profit Share</h5>
                        <button type="button" class="btn btn-success" onclick="window.location.href='{{ route('manajer.user-profit-share.create') }}'">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Profit Share
                        </button>
                    </div>

                    <div class="col-12">
                        <form id="searchForm" method="GET" class="row g-2">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="searchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari nama user..."
                                           value="{{ request('search') }}">
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="searchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <select name="role_filter" id="roleFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Role</option>
                                    <option value="owner" {{ request('role_filter') == 'owner' ? 'selected' : '' }}>Owner</option>
                                    <option value="manajer" {{ request('role_filter') == 'manajer' ? 'selected' : '' }}>Manajer</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <select name="status_filter" id="statusFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Status</option>
                                    <option value="1" {{ request('status_filter') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ request('status_filter') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">User</th>
                            <th width="10%">Role</th>
                            <th width="10%">Persentase</th>
                            <th width="10%">Status</th>
                            <th width="15%">Total Diterima</th>
                            <th width="15%">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                            @forelse($profitShares as $index => $profitShare)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="bg-light rounded-circle p-2">
                                                    @if($profitShare->role == 'owner')
                                                        <i class="fas fa-crown text-primary"></i>
                                                    @else
                                                        <i class="fas fa-user-tie text-success"></i>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0 fw-semibold">{{ $profitShare->user->nama ?? $profitShare->user->username ?? 'N/A' }}</h6>
                                                <small class="text-muted">{{ $profitShare->user->email ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $profitShare->role == 'owner' ? 'primary' : 'success' }}">
                                            {{ ucfirst($profitShare->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ number_format($profitShare->persen, 2) }}%</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $profitShare->aktif ? 'success' : 'secondary' }}">
                                            {{ $profitShare->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-primary">
                                            Rp {{ number_format($profitShare->total_diterima ?? 0, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    data-action="edit" data-id="{{ $profitShare->id_share }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    data-action="delete" data-id="{{ $profitShare->id_share }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-inbox text-muted fs-1 mb-3"></i>
                                        <p class="text-muted">Belum ada data profit share</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3">
                @if($profitShares->hasPages())
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Menampilkan {{ $profitShares->firstItem() }} - {{ $profitShares->lastItem() }} dari {{ $profitShares->total() }} data
                        </div>
                        <div>
                            {{ $profitShares->links('vendor.pagination.custom') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Profit Share Modal -->
    <div class="modal fade" id="editProfitShareModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Profit Share
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editProfitShareForm">
                    @csrf
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_persen" class="form-label">Persentase (%)</label>
                            <input type="number" class="form-control" id="edit_persen" name="persen" 
                                   step="0.01" min="0" max="100" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input type="hidden" name="aktif" value="0">
                                <input class="form-check-input" type="checkbox" id="edit_aktif" name="aktif" value="1">
                                <label class="form-check-label" for="edit_aktif">
                                    Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Test JavaScript is working
console.log('User Profit Share Index script loaded');

// Test SweetAlert2 availability
console.log('SweetAlert2 available:', typeof Swal !== 'undefined');

// Edit Profit Share
function editProfitShare(id) {
    console.log('Edit function called with id:', id);
    fetch(`/manajer/user-profit-share/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const profitShare = data.data;
                document.getElementById('edit_id').value = profitShare.id_share;
                document.getElementById('edit_persen').value = profitShare.persen;
                document.getElementById('edit_aktif').checked = profitShare.aktif;
                
                const modal = new bootstrap.Modal(document.getElementById('editProfitShareModal'));
                modal.show();
            } else {
                // Show error using global notification
                window.showNotification('error', 'Error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Show error using global notification
            window.showNotification('error', 'Error', 'Gagal mengambil data');
        });
}

// Update Profit Share
document.getElementById('editProfitShareForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const id = formData.get('id');
    
    // Add _method field for PUT
    formData.append('_method', 'PUT');
    
    fetch(`/manajer/user-profit-share/${id}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Close edit modal
        const editModal = bootstrap.Modal.getInstance(document.getElementById('editProfitShareModal'));
        editModal.hide();
        
        if (data.success) {
            // Show success notification
            window.showNotification('success', 'Sukses', data.message);
            
            // Reload after a short delay
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            // Show error using global notification
            window.showNotification('error', 'Error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Close edit modal
        const editModal = bootstrap.Modal.getInstance(document.getElementById('editProfitShareModal'));
        editModal.hide();
        
        // Show error using global notification
        window.showNotification('error', 'Error', 'Terjadi kesalahan');
    });
});

// Update summary cards
function updateSummaryCards(summary) {
    if (!summary) return;
    
    // Update total owner
    const totalOwnerEl = document.getElementById('totalOwnerValue');
    if (totalOwnerEl && summary.total_owner !== undefined) {
        totalOwnerEl.textContent = summary.total_owner;
    }
    
    // Update total manajer
    const totalManajerEl = document.getElementById('totalManajerValue');
    if (totalManajerEl && summary.total_manajer !== undefined) {
        totalManajerEl.textContent = summary.total_manajer;
    }
    
    // Update persentase owner
    const persentaseOwnerEl = document.getElementById('persentaseOwnerValue');
    if (persentaseOwnerEl && summary.persentase_owner !== undefined) {
        persentaseOwnerEl.textContent = number_format(summary.persentase_owner, 2) + '%';
    }
    
    // Update persentase manajer
    const persentaseManajerEl = document.getElementById('persentaseManajerValue');
    if (persentaseManajerEl && summary.persentase_manajer !== undefined) {
        persentaseManajerEl.textContent = number_format(summary.persentase_manajer, 2) + '%';
    }
}

// Helper function for number formatting (similar to PHP's number_format)
function number_format(number, decimals, dec_point, thousands_sep) {
    decimals = decimals || 2;
    dec_point = dec_point || ',';
    thousands_sep = thousands_sep || '.';
    
    var parts = parseFloat(number).toFixed(decimals).split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_sep);
    
    return parts.join(dec_point);
}

// Delete Profit Share
function deleteProfitShare(id) {
    console.log('Delete function called with id:', id);
    
    const doDelete = function() {
        const formData = new FormData();
        formData.append('_method', 'DELETE');
        formData.append('_token', '{{ csrf_token() }}');
        
        fetch(`/manajer/user-profit-share/${id}`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from table
                const row = document.querySelector(`button[data-action="delete"][data-id="${id}"]`).closest('tr');
                if (row) {
                    row.remove();
                }
                
                // Check if table is empty
                const tbody = document.querySelector('tbody');
                if (tbody && !tbody.querySelector('tr')) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox text-muted fs-1 mb-3"></i>
                                <p class="text-muted">Belum ada data profit share</p>
                            </td>
                        </tr>
                    `;
                }
                
                // Update summary cards
                updateSummaryCards(data.summary);
                
                // Show success notification
                window.showNotification('success', 'Sukses', data.message);
            } else {
                // Show error
                window.showNotification('error', 'Error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus data');
        });
    };
    
    // Show confirm modal with red header and trash icon
    if (typeof window.showConfirm === 'function') {
        window.showConfirm({
            type: 'delete',
            title: 'Hapus Profit Share',
            message: 'Data profit share akan dihapus permanen! Apakah Anda yakin?',
            confirmLabel: 'Hapus',
            onConfirm: doDelete
        });
    } else {
        // Fallback to regular confirm
        if (confirm('Data profit share akan dihapus permanen! Apakah Anda yakin?')) {
            doDelete();
        }
    }
}

// Add click event listeners to action buttons
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, setting up event listeners');
    
    // Edit buttons
    document.querySelectorAll('[data-action="edit"]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            console.log('Edit button clicked, id:', id);
            editProfitShare(id);
        });
    });
    
    // Delete buttons
    document.querySelectorAll('[data-action="delete"]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            console.log('Delete button clicked, id:', id);
            deleteProfitShare(id);
        });
    });
    
    console.log('Event listeners setup complete');
});
</script>
@endpush
