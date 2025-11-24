@extends('layouts.dashboard')

@section('title', 'Edit Pelanggan')

@php($activePage = 'Pelanggan')

@section('content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Pelanggan
                </h4>
                <a href="{{ route('kasir.pelanggan.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('kasir.pelanggan.update', $pelanggan) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_pelanggan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-user me-2" style="color: #3498db;"></i>Nama Pelanggan *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="nama_pelanggan" name="nama_pelanggan" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                       value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_hp" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-phone me-2" style="color: #27ae60;"></i>No. HP
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="no_hp" name="no_hp"
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                       value="{{ old('no_hp', $pelanggan->no_hp) }}">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('kasir.pelanggan.index') }}" class="btn btn-light border-0 shadow-sm px-4 py-2"
                           style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                style="background: linear-gradient(135deg, #f1c40f 0%, #d68910 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Update Pelanggan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
