@extends('layouts.dashboard')

@section('title', 'Detail Menu')

@php($activePage = 'Menu')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-utensils me-2"></i>Detail Menu
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.menu') : route('manajer.menu') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    @if(auth()->user()->role !== 'owner')
                    <a href="{{ route('manajer.menu.edit', $menu) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Utama</h5>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Nama Menu</div>
                            <div class="col-sm-8">{{ $menu->nama_menu ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Kategori</div>
                            <div class="col-sm-8">
                                <span class="badge bg-light text-dark">
                                    {{ optional($menu->kategori)->nama_kategori ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Harga</div>
                            <div class="col-sm-8 fw-bold" style="color: #f39c12;">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Stok</div>
                            <div class="col-sm-8">{{ $menu->stok }} pcs</div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Sistem</h5>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Input Oleh</div>
                            <div class="col-sm-8">{{ optional($menu->manajerInput)->full_name ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Input</div>
                            <div class="col-sm-8">
                                {{ optional($menu->created_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Terakhir Diupdate Oleh</div>
                            <div class="col-sm-8">{{ optional($menu->manajerUpdate)->full_name ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Update Terakhir</div>
                            <div class="col-sm-8">
                                {{ optional($menu->updated_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Foto Menu</h5>
                        @if ($menu->foto_menu_url)
                            <img src="{{ $menu->foto_menu_url }}" alt="Foto Menu" class="img-fluid rounded mb-2">
                            <p class="small text-muted mb-0">Foto menu</p>
                        @else
                            <p class="text-muted mb-0">Tidak ada foto menu yang diunggah.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
