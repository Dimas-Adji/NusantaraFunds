@extends('layouts.dashboard')

@section('title', 'Edit Shift Karyawan')

@php($activePage = 'Karyawan')
@php($hariOptions = $hariOptions ?? ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])

@section('header_icon', 'fas fa-business-time')
@section('header_title', 'Edit Shift Karyawan')
@section('header_subtitle', 'Ubah nama, hari, dan jam kerja untuk kombinasi shift karyawan yang dipilih.')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-business-time me-2"></i>Edit Shift Karyawan
                </h4>
                <a href="{{ route('manajer.shift-karyawan') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Shift
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-edit me-2 text-primary"></i>Form Edit Shift
                        </h5>
                        <form id="shiftEditForm" method="POST" action="{{ route('manajer.shift-karyawan.update', $shift) }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="nama_shift" class="form-label fw-semibold" style="color: #2c3e50;">Nama Shift *</label>
                                <input type="text" id="nama_shift" name="nama_shift" class="form-control" required
                                       value="{{ old('nama_shift', $shift->nama_shift) }}" placeholder="Contoh: Shift Pagi, Shift Malam">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #2c3e50;">Hari Berlaku *</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @php($oldHariInput = collect(old('hari', $selectedDays ?? [])))
                                    @foreach($hariOptions as $hari)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="hari_{{ $hari }}" name="hari[]" value="{{ $hari }}"
                                                   @checked($oldHariInput->contains($hari))>
                                            <label class="form-check-label" for="hari_{{ $hari }}">
                                                {{ ucfirst($hari) }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="jam_masuk" class="form-label fw-semibold small" style="color: #2c3e50;">Jam Masuk *</label>
                                    <input type="time" id="jam_masuk" name="jam_masuk" class="form-control" required
                                           value="{{ old('jam_masuk', \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i')) }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="jam_keluar" class="form-label fw-semibold small" style="color: #2c3e50;">Jam Keluar *</label>
                                    <input type="time" id="jam_keluar" name="jam_keluar" class="form-control" required
                                           value="{{ old('jam_keluar', \Carbon\Carbon::parse($shift->jam_keluar)->format('H:i')) }}">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label for="keterangan_shift" class="form-label fw-semibold small" style="color: #2c3e50;">Keterangan</label>
                                <textarea id="keterangan_shift" name="keterangan_shift" rows="3" class="form-control" placeholder="Contoh: Shift pagi, shift malam, lembur, dll.">{{ old('keterangan_shift', $shift->keterangan_shift) }}</textarea>
                            </div>
                            <div class="mt-3 d-flex justify-content-end">
                                <button type="submit" id="submitBtn" class="btn text-white border-0 shadow-sm px-4 py-2"
                                        style="background: linear-gradient(135deg, #2980b9 0%, #1f618d 100%); border-radius: 8px; font-weight: 500;" disabled>
                                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('shiftEditForm');
            var submitBtn = document.getElementById('submitBtn');
            
            if (!form || !submitBtn) {
                return;
            }

            // Store original values
            var originalValues = {
                nama_shift: '{{ $shift->nama_shift }}',
                jam_masuk: '{{ \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i') }}',
                jam_keluar: '{{ \Carbon\Carbon::parse($shift->jam_keluar)->format('H:i') }}',
                keterangan_shift: '{{ $shift->keterangan_shift ?? '' }}',
                hari: @json($selectedDays ?? [])
            };

            // Function to check if form has changes
            function hasChanges() {
                var currentValues = {
                    nama_shift: (document.getElementById('nama_shift')?.value || '').trim(),
                    jam_masuk: (document.getElementById('jam_masuk')?.value || '').trim(),
                    jam_keluar: (document.getElementById('jam_keluar')?.value || '').trim(),
                    keterangan_shift: (document.getElementById('keterangan_shift')?.value || '').trim(),
                    hari: Array.prototype.slice.call(document.querySelectorAll('input[name="hari[]"]:checked'))
                        .map(function(el) { return el.value; })
                };

                // Check each field for changes
                if (currentValues.nama_shift !== originalValues.nama_shift) return true;
                if (currentValues.jam_masuk !== originalValues.jam_masuk) return true;
                if (currentValues.jam_keluar !== originalValues.jam_keluar) return true;
                if (currentValues.keterangan_shift !== originalValues.keterangan_shift) return true;
                
                // Check hari array (sort both arrays for comparison)
                var sortedOriginal = [...originalValues.hari].sort();
                var sortedCurrent = [...currentValues.hari].sort();
                if (sortedOriginal.length !== sortedCurrent.length) return true;
                for (var i = 0; i < sortedOriginal.length; i++) {
                    if (sortedOriginal[i] !== sortedCurrent[i]) return true;
                }

                return false;
            }

            // Function to update submit button state
            function updateSubmitButton() {
                var changed = hasChanges();
                submitBtn.disabled = !changed;
                
                if (changed) {
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                } else {
                    submitBtn.style.opacity = '0.6';
                    submitBtn.style.cursor = 'not-allowed';
                }
            }

            // Add event listeners to all form inputs
            document.getElementById('nama_shift').addEventListener('input', updateSubmitButton);
            document.getElementById('jam_masuk').addEventListener('change', updateSubmitButton);
            document.getElementById('jam_keluar').addEventListener('change', updateSubmitButton);
            document.getElementById('keterangan_shift').addEventListener('input', updateSubmitButton);
            
            // Add event listeners to checkboxes
            document.querySelectorAll('input[name="hari[]"]').forEach(function(checkbox) {
                checkbox.addEventListener('change', updateSubmitButton);
            });

            // Initial button state
            updateSubmitButton();

            // Form submission handler
            form.addEventListener('submit', function (e) {
                if (form.dataset.confirmed === 'true') {
                    return;
                }

                e.preventDefault();

                if (!hasChanges()) {
                    return; // Don't submit if no changes
                }

                var nama = (document.getElementById('nama_shift')?.value || '').trim() || '-';
                var jamMasuk = (document.getElementById('jam_masuk')?.value || '').trim() || '-';
                var jamKeluar = (document.getElementById('jam_keluar')?.value || '').trim() || '-';
                var keterangan = (document.getElementById('keterangan_shift')?.value || '').trim() || '-';

                var hariInputs = Array.prototype.slice.call(document.querySelectorAll('input[name="hari[]"]:checked'));
                var hariList = hariInputs.map(function (el) {
                    var value = (el.value || '').toString();
                    if (!value) {
                        return '';
                    }
                    return value.charAt(0).toUpperCase() + value.slice(1);
                }).filter(function (v) { return v; });
                var hariText = hariList.length ? hariList.join(', ') : '-';

                var messageLines = [
                    'Apakah Anda yakin ingin menyimpan perubahan shift berikut?',
                    '',
                    'Nama Shift : ' + nama,
                    'Hari       : ' + hariText,
                    'Jam        : ' + jamMasuk + ' - ' + jamKeluar,
                    'Keterangan : ' + keterangan,
                ];

                var doSubmit = function () {
                    form.dataset.confirmed = 'true';
                    form.submit();
                };

                if (typeof window.showConfirm === 'function') {
                    window.showConfirm({
                        type: 'update',
                        title: 'Konfirmasi Edit Shift',
                        message: messageLines.join('\n'),
                        confirmLabel: 'Simpan',
                        onConfirm: doSubmit,
                    });
                } else {
                    if (confirm(messageLines.join('\n'))) {
                        doSubmit();
                    }
                }
            });
        });
    </script>
@endpush
