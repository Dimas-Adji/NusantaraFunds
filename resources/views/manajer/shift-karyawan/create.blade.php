@extends('layouts.dashboard')

@section('title', 'Tambah Shift Karyawan')

@php($activePage = 'Karyawan')
@php($hariOptions = ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])

@section('header_icon', 'fas fa-business-time')
@section('header_title', 'Tambah Shift Karyawan')
@section('header_subtitle', 'Buat shift baru dan atur hari serta jam kerja untuk karyawan.')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-business-time me-2"></i>Tambah Shift Karyawan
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
                            <i class="fas fa-plus-circle me-2 text-success"></i>Form Tambah Shift
                        </h5>
                        <form id="shiftCreateForm" method="POST" action="{{ route('manajer.shift-karyawan.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="nama_shift" class="form-label fw-semibold" style="color: #2c3e50;">Nama Shift *</label>
                                <input type="text" id="nama_shift" name="nama_shift" class="form-control" required
                                       value="{{ old('nama_shift') }}" placeholder="Contoh: Shift Pagi, Shift Malam">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="color: #2c3e50;">Hari Berlaku *</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @php($oldHariInput = collect(old('hari', [])))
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
                                    <input type="time" id="jam_masuk" name="jam_masuk" class="form-control" required value="{{ old('jam_masuk') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="jam_keluar" class="form-label fw-semibold small" style="color: #2c3e50;">Jam Keluar *</label>
                                    <input type="time" id="jam_keluar" name="jam_keluar" class="form-control" required value="{{ old('jam_keluar') }}">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label for="keterangan_shift" class="form-label fw-semibold small" style="color: #2c3e50;">Keterangan</label>
                                <textarea id="keterangan_shift" name="keterangan_shift" rows="3" class="form-control" placeholder="Contoh: Shift pagi, shift malam, lembur, dll.">{{ old('keterangan_shift') }}</textarea>
                            </div>
                            <div class="mt-3 d-flex justify-content-end">
                                <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                        style="background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%); border-radius: 8px; font-weight: 500;">
                                    <i class="fas fa-save me-2"></i>Simpan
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
            var form = document.getElementById('shiftCreateForm');
            if (!form) {
                return;
            }

            form.addEventListener('submit', function (e) {
                if (form.dataset.confirmed === 'true') {
                    return;
                }

                e.preventDefault();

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
                    'Apakah Anda yakin ingin menambahkan shift berikut?',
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
                        type: 'create',
                        title: 'Konfirmasi Tambah Shift',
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
