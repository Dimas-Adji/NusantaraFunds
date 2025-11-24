@extends('layouts.dashboard')

@section('title', 'Transaksi Kasir')

@php($activePage = 'Transaksi')

@section('content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        @continue(in_array($error, [
                            'Nomor HP harus 10-15 digit angka.',
                        ], true))
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <h5 class="mb-1"><i class="fas fa-cash-register me-2"></i>Transaksi Kasir</h5>
                        <div class="small">
                            Status Kasir:
                            @if($kasirIsOpen ?? false)
                                <span class="text-success fw-semibold">Terbuka{{ $kasirOpenDateLabel ? ' (' . $kasirOpenDateLabel . ')' : '' }}</span>
                            @else
                                <span class="text-danger fw-semibold">Tertutup</span>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-history me-1"></i>Riwayat Transaksi
                        </a>
                        <form method="POST" action="{{ route('kasir.transaksi.buka-kasir') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm" @if($kasirIsOpen ?? false) disabled @endif>
                                <i class="fas fa-door-open me-1"></i>Buka Kasir
                            </button>
                        </form>
                        @if($kasirIsOpen ?? false)
                            <a href="{{ route('kasir.transaksi.tutup-kasir.show') }}" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-door-closed me-1"></i>Tutup Kasir
                            </a>
                        @else
                            <button type="button" class="btn btn-outline-danger btn-sm" disabled>
                                <i class="fas fa-door-closed me-1"></i>Tutup Kasir
                            </button>
                        @endif
                    </div>
                </div>
                <p class="mb-0 text-muted small">Input penjualan menu harian kasir, atur jumlah pesanan, metode pembayaran, dan simpan sebagai transaksi.</p>
            </div>
            <div class="card-body">
                <div id="ajaxErrorAlert" class="alert alert-danger d-none"></div>
                <form method="POST" action="{{ route('kasir.transaksi.store') }}" id="formTransaksiKasir" @if(!($kasirIsOpen ?? false)) data-locked="1" @endif>
                    @csrf

                    <div class="row mb-4">
                        <div class="col-lg-6 mb-3">
                            <div class="card border-0 h-100 bg-light">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-user me-2"></i>Data Pelanggan & Pembayaran</h6>
                                    <div class="mb-3">
                                        <label for="pelanggan_select" class="form-label">Pilih Pelanggan</label>
                                        <select id="pelanggan_select" class="form-select">
                                            <option value="">[Pelanggan baru] Input manual</option>
                                            @foreach ($pelangganList as $pelanggan)
                                                <option
                                                    value="{{ $pelanggan->id_pelanggan }}"
                                                    data-nama="{{ $pelanggan->nama_pelanggan }}"
                                                    data-no_hp="{{ $pelanggan->no_hp }}"
                                                >
                                                    {{ $pelanggan->nama_pelanggan }}@if($pelanggan->no_hp) ({{ $pelanggan->no_hp }})@endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" id="pelanggan_id" name="pelanggan_id" value="">
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nama_pelanggan"
                                            name="nama_pelanggan"
                                            value="{{ old('nama_pelanggan') }}"
                                            required
                                        >
                                    </div>
                                    <div class="mb-3">
                                        <label for="no_hp" class="form-label">No. HP</label>
                                        <input
                                            type="text"
                                            class="form-control @error('no_hp') is-invalid @enderror"
                                            id="no_hp"
                                            name="no_hp"
                                            value="{{ old('no_hp') }}"
                                        >
                                        @error('no_hp')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                                        <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                                            <option value="">Pilih metode</option>
                                            <option value="cash" @selected(old('metode_pembayaran') === 'cash')>Cash</option>
                                            <option value="dana" @selected(old('metode_pembayaran') === 'dana')>DANA</option>
                                            <option value="qris" @selected(old('metode_pembayaran') === 'qris')>QRIS</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <div class="card border-0 h-100 bg-light">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-1"><i class="fas fa-receipt me-2"></i>Ringkasan Transaksi</h6>
                                    <p class="text-muted small mb-3">Daftar menu yang dipilih beserta harga, jumlah, dan subtotal.</p>

                                    <div id="ringkasanItems" class="mb-3" style="max-height: 190px; overflow-y: auto;">
                                        <p class="text-muted small mb-0" id="ringkasanEmpty">Belum ada menu yang dipilih.</p>
                                        <div id="ringkasanItemsList" class="small"></div>
                                    </div>

                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span>Total Harga</span>
                                        <span id="totalHarga">Rp 0</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span>Diskon Total</span>
                                        <span id="diskonTotal">Rp 0</span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total Bayar</span>
                                        <span id="totalBayar">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="fas fa-utensils me-2"></i>Daftar Menu</h6>
                                <div class="dropdown">
                                    <button class="btn btn-outline-primary dropdown-toggle" type="button" id="menuViewDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-table me-1"></i> Tabel
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="menuViewDropdown">
                                        <li>
                                            <a class="dropdown-item menu-view-option active" href="#" data-view="table">
                                                <i class="fas fa-table me-2"></i> Tabel
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item menu-view-option" href="#" data-view="card">
                                                <i class="fas fa-th-large me-2"></i> Card
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-2 mb-3">
                                <div class="col-md-8">
                                    <div class="input-group position-relative">
                                        <input type="text" id="menuSearchInput"
                                               class="form-control border-primary rounded-pill"
                                               style="padding: 10px;"
                                               placeholder="Cari menu (nama / ID)">
                                        <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                                style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                                type="button" id="menuSearchButton">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <select id="menuCategoryFilter" class="form-select border-primary rounded-pill">
                                        <option value="">Semua Kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id_kategori }}">{{ $category->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div id="menuTableViewContainer">
                                <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                                    <table class="table table-hover align-middle" id="menuTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nama Menu</th>
                                                <th>Kategori</th>
                                                <th>Harga</th>
                                                <th>Stok</th>
                                                <th style="width: 18%">Pilih</th>
                                            </tr>
                                        </thead>
                                        <tbody id="menuTableBody">
                                            @php($rowNumber = 1)
                                            @foreach ($menuGroups as $kategori => $menus)
                                                @foreach ($menus as $menu)
                                                    <tr class="menu-row"
                                                        data-menu-id="{{ $menu->id_menu }}"
                                                        data-menu-name="{{ $menu->nama_menu }}"
                                                        data-category-id="{{ $menu->id_kategori }}"
                                                        data-original-index="{{ $rowNumber }}">
                                                        <td class="menu-name">{{ $menu->nama_menu }}</td>
                                                        <td>{{ optional($menu->kategori)->nama_kategori ?? '-' }}</td>
                                                        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                                        <td class="menu-stock" data-stock="{{ $menu->stok }}">{{ $menu->stok }}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <button type="button"
                                                                        class="btn btn-sm btn-outline-primary btn-toggle-menu"
                                                                        data-menu-id="{{ $menu->id_menu }}"
                                                                        data-price="{{ $menu->harga }}"
                                                                        data-stock="{{ $menu->stok }}">
                                                                    <i class="fas fa-plus"></i>
                                                                </button>
                                                                <div class="input-group input-group-sm ms-2 flex-grow-1 qty-wrapper d-none">
                                                                    <span class="input-group-text">Qty</span>
                                                                    <input type="number" min="1" max="{{ $menu->stok }}"
                                                                           class="form-control qty-input"
                                                                           data-menu-id="{{ $menu->id_menu }}"
                                                                           data-price="{{ $menu->harga }}"
                                                                           data-initial-qty="{{ (int) old('menu.' . $menu->id_menu, 0) }}">
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @php($rowNumber++)
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div id="menuCardViewContainer" class="d-none">
                                <div class="row g-3" id="menuCardContainer">
                                    @php($cardIndex = 1)
                                    @foreach ($menuGroups as $kategori => $menus)
                                        @foreach ($menus as $menu)
                                            <div class="col-xl-3 col-lg-4 col-md-6 col-12 menu-card-item"
                                                 data-menu-id="{{ $menu->id_menu }}"
                                                 data-menu-name="{{ $menu->nama_menu }}"
                                                 data-category-id="{{ $menu->id_kategori }}"
                                                 data-original-index="{{ $cardIndex }}">
                                                @php($cardIndex++)
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-img-top position-relative" style="height: 160px; overflow: hidden;">
                                                        @php($fotoUrl = $menu->foto_menu_url ?? null)
                                                        <img
                                                            src="{{ $fotoUrl ?? asset('images/default-menu.png') }}"
                                                            class="card-img h-100 w-100 object-fit-cover"
                                                            style="object-fit: cover;"
                                                            alt="{{ $menu->nama_menu }}">
                                                    </div>
                                                    <div class="card-body d-flex flex-column">
                                                        <div class="mb-2">
                                                            <h6 class="card-title mb-1">{{ $menu->nama_menu }}</h6>
                                                            <span class="badge bg-light text-dark mb-2">
                                                                {{ optional($menu->kategori)->nama_kategori ?? '-' }}
                                                            </span>
                                                        </div>
                                                        <div class="mt-auto">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <span class="fw-bold text-warning">
                                                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                                                </span>
                                                                <small class="text-primary menu-stock-text">{{ $menu->stok }} pcs</small>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button type="button"
                                                                        class="btn btn-sm btn-outline-primary btn-toggle-menu"
                                                                        data-menu-id="{{ $menu->id_menu }}"
                                                                        data-price="{{ $menu->harga }}"
                                                                        data-stock="{{ $menu->stok }}">
                                                                    <i class="fas fa-plus"></i>
                                                                </button>
                                                                <div class="input-group input-group-sm ms-2 flex-grow-1 qty-wrapper d-none">
                                                                    <span class="input-group-text">Qty</span>
                                                                    <input type="number" min="1" max="{{ $menu->stok }}"
                                                                           class="form-control qty-input"
                                                                           data-menu-id="{{ $menu->id_menu }}"
                                                                           data-price="{{ $menu->harga }}"
                                                                           data-initial-qty="{{ (int) old('menu.' . $menu->id_menu, 0) }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3 gap-2">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalStrukTransaksi" tabindex="-1" aria-labelledby="modalStrukTransaksiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalStrukTransaksiLabel">
                        <i class="fas fa-receipt me-2"></i>Struk Transaksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1">Pratinjau struk transaksi sebelum disimpan.</p>
                    <p class="mb-2 small text-muted">ID Transaksi: <span id="modalStrukTransaksiId">-</span></p>
                    <div class="border rounded bg-white" style="max-height: 400px; overflow-y: auto;">
                        <div id="modalStrukPreview" class="p-3 small"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-outline-primary" id="btnCetakStrukModal">
                        <i class="fas fa-print me-1"></i>Cetak Struk
                    </button>
                    <button type="button" class="btn btn-primary" id="btnSelesaiTransaksiModal">
                        <i class="fas fa-check me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const kasirIsOpen = @json($kasirIsOpen ?? false);
            const metodePembayaranSelect = document.getElementById('metode_pembayaran');
            const pelangganSelect = document.getElementById('pelanggan_select');
            const pelangganIdInput = document.getElementById('pelanggan_id');
            const namaPelangganInput = document.getElementById('nama_pelanggan');
            const noHpInput = document.getElementById('no_hp');
            const searchInput = document.getElementById('menuSearchInput');
            const categoryFilter = document.getElementById('menuCategoryFilter');
            const tableViewContainer = document.getElementById('menuTableViewContainer');
            const cardViewContainer = document.getElementById('menuCardViewContainer');
            const viewDropdown = document.getElementById('menuViewDropdown');
            const menuTableBody = document.getElementById('menuTableBody');
            const menuCardContainer = document.getElementById('menuCardContainer');
            const ringkasanList = document.getElementById('ringkasanItemsList');
            const ringkasanEmpty = document.getElementById('ringkasanEmpty');
            const formTransaksi = document.querySelector('form[action="{{ route('kasir.transaksi.store') }}"]');
            const resetButtonForm = formTransaksi ? formTransaksi.querySelector('button[type="reset"]') : null;
            const ajaxErrorAlert = document.getElementById('ajaxErrorAlert');
            const modalStrukEl = document.getElementById('modalStrukTransaksi');
            const modalStrukIdSpan = document.getElementById('modalStrukTransaksiId');
            const modalStrukPreview = document.getElementById('modalStrukPreview');
            const btnCetakStrukModal = document.getElementById('btnCetakStrukModal');
            const btnSelesaiTransaksiModal = document.getElementById('btnSelesaiTransaksiModal');

            let lastStrukUrl = '';

            function setFormLockedState(locked) {
                const allInputs = document.querySelectorAll('#formTransaksiKasir input, #formTransaksiKasir select, #formTransaksiKasir button');
                allInputs.forEach(function (el) {
                    const isControlButton = el.closest('form') && (el.closest('form').action.includes('buka-kasir') || el.closest('form').action.includes('tutup-kasir'));
                    if (isControlButton) {
                        return;
                    }

                    if (el.type === 'hidden') {
                        return;
                    }

                    if (locked) {
                        el.disabled = true;
                    } else {
                        el.disabled = false;
                    }
                });
            }

            if (!kasirIsOpen) {
                setFormLockedState(true);
            }

            const menuState = new Map(); // key: menuId, value: { selected: bool, qty: number, selectedAt: number }
            let currentView = 'table';
            let selectionCounter = 0;

            function getActiveQtyInputs() {
                return document.querySelectorAll('.qty-input[name^="menu["]');
            }

            function syncPelangganFromSelect() {
                if (!pelangganSelect || !namaPelangganInput || !noHpInput) {
                    return;
                }

                const selectedId = pelangganSelect.value || '';

                // Jika kosong = pelanggan baru, bersihkan field dan id
                if (!selectedId) {
                    namaPelangganInput.value = '';
                    noHpInput.value = '';
                    if (pelangganIdInput) {
                        pelangganIdInput.value = '';
                    }
                    return;
                }

                const selectedOption = pelangganSelect.options[pelangganSelect.selectedIndex];
                if (!selectedOption) {
                    return;
                }

                const nama = selectedOption.getAttribute('data-nama') || '';
                const hp = selectedOption.getAttribute('data-no_hp') || '';

                if (pelangganIdInput) {
                    pelangganIdInput.value = selectedId;
                }

                if (nama) {
                    namaPelangganInput.value = nama;
                }
                if (hp) {
                    noHpInput.value = hp;
                }
            }

            if (pelangganSelect) {
                pelangganSelect.addEventListener('change', syncPelangganFromSelect);
            }

            function renderStrukPreview() {
                if (!modalStrukPreview) {
                    return;
                }

                let items = [];
                let totalHarga = 0;

                menuState.forEach(function (state, menuId) {
                    if (!state.selected || !state.qty || state.qty <= 0) {
                        return;
                    }

                    const qty = state.qty;

                    let name = '';
                    let price = 0;

                    if (menuTableBody) {
                        const row = menuTableBody.querySelector('tr.menu-row[data-menu-id="' + menuId + '"]');
                        if (row) {
                            name = row.dataset.menuName || '';
                        }
                    }

                    const qtyInput = document.querySelector('.qty-input[data-menu-id="' + menuId + '"]');
                    if (qtyInput) {
                        price = parseFloat(qtyInput.dataset.price || '0') || 0;
                    }

                    const subtotal = price * qty;
                    totalHarga += subtotal;

                    items.push({
                        menuId: menuId,
                        name: name || menuId,
                        qty: qty,
                        price: price,
                        subtotal: subtotal,
                    });
                });

                let diskonTotal = 0;
                if (totalHarga >= 100000) {
                    diskonTotal = totalHarga * 0.05;
                }
                const totalBayar = totalHarga - diskonTotal;

                const namaInput = document.getElementById('nama_pelanggan');
                const noHpInput = document.getElementById('no_hp');
                const namaPelanggan = (namaInput ? namaInput.value.trim() : '') || 'Tanpa Nama';
                const noHp = (noHpInput ? noHpInput.value.trim() : '') || '-';

                const metode = metodePembayaranSelect ? (metodePembayaranSelect.value || '-') : '-';
                const statusPembayaran = 'Lunas';

                const now = new Date();
                const pad = (n) => String(n).padStart(2, '0');
                const tanggalStr = pad(now.getDate()) + '/' + pad(now.getMonth() + 1) + '/' + now.getFullYear() +
                    ' ' + pad(now.getHours()) + ':' + pad(now.getMinutes());

                let html = '';

                html += '<div class="text-center mb-2">';
                html += '<h6 class="mb-1">NusantaraFunds</h6>';
                html += '<div class="small">' + tanggalStr + '</div>';
                html += '</div>';

                html += '<hr class="my-2">';
                html += '<div class="mb-2">';
                html += '<div class="d-flex justify-content-between"><span class="fw-bold">Pelanggan:</span><span>' + namaPelanggan + '</span></div>';
                html += '<div class="d-flex justify-content-between"><span class="fw-bold">No. HP:</span><span>' + noHp + '</span></div>';
                html += '<div class="d-flex justify-content-between"><span class="fw-bold">Metode Bayar:</span><span>' + metode.toUpperCase() + '</span></div>';
                html += '<div class="d-flex justify-content-between"><span class="fw-bold">Status:</span><span>' + statusPembayaran + '</span></div>';
                html += '</div>';

                html += '<hr class="my-2">';

                if (!items.length) {
                    html += '<p class="text-muted small mb-0">Belum ada menu yang dipilih.</p>';
                } else {
                    items.forEach(function (item) {
                        html += '<div class="d-flex justify-content-between mb-1">';
                        html += '<div>';
                        html += '<div>' + item.name + '</div>';
                        html += '<div class="small">' + item.qty + ' x Rp ' + item.price.toLocaleString('id-ID') + '</div>';
                        html += '</div>';
                        html += '<div>Rp ' + item.subtotal.toLocaleString('id-ID') + '</div>';
                        html += '</div>';
                    });
                }

                html += '<hr class="my-2">';
                html += '<div class="mb-1 d-flex justify-content-between"><span>Total Harga:</span><span>Rp ' + totalHarga.toLocaleString('id-ID') + '</span></div>';
                html += '<div class="mb-1 d-flex justify-content-between"><span>Diskon Total:</span><span>-Rp ' + diskonTotal.toLocaleString('id-ID') + '</span></div>';
                html += '<div class="fw-bold d-flex justify-content-between"><span>Total Bayar:</span><span>Rp ' + totalBayar.toLocaleString('id-ID') + '</span></div>';

                modalStrukPreview.innerHTML = html;
            }

            function recalcTotals() {
                let totalHarga = 0;

                getActiveQtyInputs().forEach(function (input) {
                    const qty = parseInt(input.value || '0', 10);
                    const price = parseFloat(input.dataset.price || '0');

                    if (!isNaN(qty) && qty > 0 && !isNaN(price)) {
                        totalHarga += qty * price;
                    }
                });

                let diskonTotal = 0;

                if (totalHarga >= 100000) {
                    diskonTotal = totalHarga * 0.05;
                }

                const totalBayar = totalHarga - diskonTotal;

                document.getElementById('totalHarga').textContent = 'Rp ' + totalHarga.toLocaleString('id-ID');
                document.getElementById('diskonTotal').textContent = 'Rp ' + diskonTotal.toLocaleString('id-ID');
                document.getElementById('totalBayar').textContent = 'Rp ' + totalBayar.toLocaleString('id-ID');

                updateRingkasanItems(totalHarga, diskonTotal, totalBayar);
            }

            function updateRingkasanItems(totalHarga, diskonTotal, totalBayar) {
                if (!ringkasanList || !ringkasanEmpty) {
                    return;
                }

                let items = [];

                menuState.forEach(function (state, menuId) {
                    if (state.selected && state.qty > 0) {
                        items.push({
                            menuId: menuId,
                            qty: state.qty,
                        });
                    }
                });

                ringkasanList.innerHTML = '';

                if (items.length === 0) {
                    ringkasanEmpty.classList.remove('d-none');
                    return;
                }

                ringkasanEmpty.classList.add('d-none');

                let html = '';

                items.forEach(function (item) {
                    const menuId = item.menuId;
                    const qty = item.qty;

                    let name = '';
                    let price = 0;

                    if (menuTableBody) {
                        const row = menuTableBody.querySelector('tr.menu-row[data-menu-id="' + menuId + '"]');
                        if (row) {
                            name = row.dataset.menuName || '';
                        }
                    }

                    const qtyInput = document.querySelector('.qty-input[data-menu-id="' + menuId + '"]');
                    if (qtyInput) {
                        price = parseFloat(qtyInput.dataset.price || '0') || 0;
                    }

                    const subtotal = price * qty;

                    const displayName = name || menuId;
                    const displayPrice = isNaN(price) ? 0 : price;
                    const displaySubtotal = isNaN(subtotal) ? 0 : subtotal;

                    html += '<div class="d-flex justify-content-between align-items-center mb-1">' +
                        '<div class="fw-semibold d-flex flex-wrap align-items-center gap-1">' +
                        '<span>' + displayName + '</span>' +
                        '<span class="text-muted small">' + qty + ' x Rp ' + displayPrice.toLocaleString('id-ID') + '</span>' +
                        '</div>' +
                        '<div class="fw-semibold small">Rp ' + displaySubtotal.toLocaleString('id-ID') + '</div>' +
                        '</div>';
                });

                ringkasanList.innerHTML = html;
            }

            function filterMenu() {
                const filter = (searchInput?.value || '').trim().toLowerCase();
                const category = categoryFilter?.value || '';

                const tableRows = document.querySelectorAll('#menuTableBody tr.menu-row');
                tableRows.forEach(function (row) {
                    const name = (row.dataset.menuName || '').toLowerCase();
                    const id = (row.dataset.menuId || '').toLowerCase();
                    const catId = row.dataset.categoryId || '';

                    const matchText = !filter || id.includes(filter) || name.includes(filter);
                    const matchCat = !category || category === catId;

                    row.style.display = matchText && matchCat ? '' : 'none';
                });

                const cards = document.querySelectorAll('.menu-card-item');
                cards.forEach(function (card) {
                    const name = (card.dataset.menuName || '').toLowerCase();
                    const id = (card.dataset.menuId || '').toLowerCase();
                    const catId = card.dataset.categoryId || '';

                    const matchText = !filter || id.includes(filter) || name.includes(filter);
                    const matchCat = !category || category === catId;

                    card.style.display = matchText && matchCat ? '' : 'none';
                });
            }

            function updateDisplayedStocks() {
                if (menuTableBody) {
                    const rows = menuTableBody.querySelectorAll('tr.menu-row');

                    rows.forEach(function (row) {
                        const menuId = row.dataset.menuId || '';
                        if (!menuId) {
                            return;
                        }

                        const stockCell = row.querySelector('.menu-stock');
                        if (!stockCell) {
                            return;
                        }

                        const baseStock = parseInt(stockCell.dataset.stock || '0', 10) || 0;
                        const state = menuState.get(menuId) || { qty: 0 };
                        const usedQty = state.qty || 0;
                        const displayStock = Math.max(baseStock - usedQty, 0);

                        stockCell.textContent = displayStock;
                    });
                }

                if (menuCardContainer) {
                    const cards = menuCardContainer.querySelectorAll('.menu-card-item');

                    cards.forEach(function (card) {
                        const menuId = card.dataset.menuId || '';
                        if (!menuId) {
                            return;
                        }

                        const stockTextEl = card.querySelector('.menu-stock-text');
                        if (!stockTextEl) {
                            return;
                        }

                        let baseStock = 0;
                        if (menuTableBody) {
                            const row = menuTableBody.querySelector('tr.menu-row[data-menu-id="' + menuId + '"]');
                            if (row) {
                                const stockCell = row.querySelector('.menu-stock');
                                if (stockCell) {
                                    baseStock = parseInt(stockCell.dataset.stock || '0', 10) || 0;
                                }
                            }
                        }

                        const state = menuState.get(menuId) || { qty: 0 };
                        const usedQty = state.qty || 0;
                        const displayStock = Math.max(baseStock - usedQty, 0);

                        stockTextEl.textContent = displayStock + ' pcs';
                    });
                }
            }

            function reorderMenus() {
                if (!menuTableBody) {
                    return;
                }

                const rows = Array.from(menuTableBody.querySelectorAll('tr.menu-row'));

                rows.sort(function (a, b) {
                    const idA = a.dataset.menuId || '';
                    const idB = b.dataset.menuId || '';
                    const stateA = menuState.get(idA) || { selected: false, qty: 0, selectedAt: 0 };
                    const stateB = menuState.get(idB) || { selected: false, qty: 0, selectedAt: 0 };

                    const selA = stateA.selected && stateA.qty > 0;
                    const selB = stateB.selected && stateB.qty > 0;

                    if (selA && !selB) {
                        return -1;
                    }
                    if (!selA && selB) {
                        return 1;
                    }

                    if (selA && selB) {
                        const sa = stateA.selectedAt || 0;
                        const sb = stateB.selectedAt || 0;
                        return sb - sa; // LIFO: yang terbaru di atas
                    }

                    const idxA = parseInt(a.dataset.originalIndex || '0', 10) || 0;
                    const idxB = parseInt(b.dataset.originalIndex || '0', 10) || 0;
                    return idxA - idxB;
                });

                rows.forEach(function (row) {
                    menuTableBody.appendChild(row);
                });

                if (menuCardContainer) {
                    const idsInOrder = rows.map(function (row) {
                        return row.dataset.menuId || '';
                    });

                    idsInOrder.forEach(function (id) {
                        if (!id) {
                            return;
                        }
                        const card = menuCardContainer.querySelector('.menu-card-item[data-menu-id="' + id + '"]');
                        if (card) {
                            menuCardContainer.appendChild(card);
                        }
                    });
                }
            }

            function applyStateToDom(menuId) {
                const state = menuState.get(menuId) || { selected: false, qty: 0 };
                const selected = state.selected && state.qty > 0;

                function applyToElement(container) {
                    if (!container) {
                        return;
                    }

                    const btn = container.querySelector('.btn-toggle-menu');
                    const qtyWrapper = container.querySelector('.qty-wrapper');
                    const qtyInput = qtyWrapper ? qtyWrapper.querySelector('.qty-input') : null;

                    if (btn) {
                        if (selected) {
                            btn.classList.remove('btn-outline-primary');
                            btn.classList.add('btn-success');
                            btn.innerHTML = '<i class="fas fa-check"></i>';
                        } else {
                            btn.classList.remove('btn-success');
                            btn.classList.add('btn-outline-primary');
                            btn.innerHTML = '<i class="fas fa-plus"></i>';
                        }
                    }

                    if (qtyWrapper && qtyInput) {
                        if (selected) {
                            qtyWrapper.classList.remove('d-none');
                            qtyInput.value = state.qty > 0 ? state.qty : 1;
                        } else {
                            qtyWrapper.classList.add('d-none');
                            qtyInput.value = '';
                        }
                    }
                }

                const row = menuTableBody
                    ? menuTableBody.querySelector('tr.menu-row[data-menu-id="' + menuId + '"]')
                    : null;
                const card = menuCardContainer
                    ? menuCardContainer.querySelector('.menu-card-item[data-menu-id="' + menuId + '"]')
                    : null;

                applyToElement(row);
                applyToElement(card);
            }

            function syncNamesForCurrentView() {
                menuState.forEach(function (state, menuId) {
                    const rowInput = menuTableBody
                        ? menuTableBody.querySelector('.qty-input[data-menu-id="' + menuId + '"]')
                        : null;
                    const cardInput = menuCardContainer
                        ? menuCardContainer.querySelector('.qty-input[data-menu-id="' + menuId + '"]')
                        : null;

                    const selected = state.selected && state.qty > 0;

                    if (!selected) {
                        if (rowInput) {
                            rowInput.removeAttribute('name');
                        }
                        if (cardInput) {
                            cardInput.removeAttribute('name');
                        }
                        return;
                    }

                    if (currentView === 'card') {
                        if (cardInput) {
                            cardInput.name = 'menu[' + menuId + ']';
                            cardInput.value = state.qty;
                        }
                        if (rowInput) {
                            rowInput.removeAttribute('name');
                            rowInput.value = state.qty;
                        }
                    } else {
                        if (rowInput) {
                            rowInput.name = 'menu[' + menuId + ']';
                            rowInput.value = state.qty;
                        }
                        if (cardInput) {
                            cardInput.removeAttribute('name');
                            cardInput.value = state.qty;
                        }
                    }
                });
            }

            function updateMenuState(menuId, selected, qty) {
                const prev = menuState.get(menuId) || { selected: false, qty: 0, selectedAt: 0 };
                const prevSelected = prev.selected && prev.qty > 0;

                let normalizedQty = parseInt(qty || '0', 10);
                if (isNaN(normalizedQty) || normalizedQty <= 0) {
                    normalizedQty = 0;
                }

                if (selected && normalizedQty <= 0) {
                    normalizedQty = 1;
                }

                const state = {
                    selected: selected && normalizedQty > 0,
                    qty: selected && normalizedQty > 0 ? normalizedQty : 0,
                    selectedAt: prev.selectedAt || 0,
                };

                const nowSelected = state.selected && state.qty > 0;

                if (nowSelected) {
                    if (!prevSelected) {
                        state.selectedAt = ++selectionCounter;
                    }
                } else {
                    state.selectedAt = 0;
                }

                menuState.set(menuId, state);

                reorderMenus();
                applyStateToDom(menuId);
                syncNamesForCurrentView();
                updateDisplayedStocks();
                recalcTotals();
            }

            function toggleMenuSelection(menuId) {
                const prev = menuState.get(menuId) || { selected: false, qty: 0 };
                const currentlySelected = prev.selected && prev.qty > 0;
                const newSelected = !currentlySelected;
                const newQty = newSelected ? (prev.qty > 0 ? prev.qty : 1) : 0;
                updateMenuState(menuId, newSelected, newQty);
            }

            function initializeMenuState() {
                const qtyInputs = document.querySelectorAll('.qty-input');

                qtyInputs.forEach(function (input) {
                    const menuId = input.dataset.menuId;
                    if (!menuId) {
                        return;
                    }

                    const initialQty = parseInt(input.dataset.initialQty || '0', 10);

                    if (!menuState.has(menuId)) {
                        menuState.set(menuId, { selected: false, qty: 0, selectedAt: 0 });
                    }

                    const state = menuState.get(menuId);

                    if (initialQty > 0) {
                        state.selected = true;
                        state.qty = initialQty;
                        state.selectedAt = ++selectionCounter;
                    }
                });

                reorderMenus();

                menuState.forEach(function (state, menuId) {
                    applyStateToDom(menuId);
                });

                syncNamesForCurrentView();
                updateDisplayedStocks();
                recalcTotals();
            }

            function resetTransaksiForm() {
                if (formTransaksi) {
                    formTransaksi.reset();
                }

                menuState.clear();
                selectionCounter = 0;

                document.querySelectorAll('.btn-toggle-menu').forEach(function (btn) {
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-primary');
                    btn.innerHTML = '<i class="fas fa-plus"></i>';
                });

                document.querySelectorAll('.qty-wrapper').forEach(function (wrapper) {
                    wrapper.classList.add('d-none');
                    const input = wrapper.querySelector('.qty-input');
                    if (input) {
                        input.value = '';
                        input.removeAttribute('name');
                    }
                });

                if (menuTableBody) {
                    const rows = menuTableBody.querySelectorAll('tr.menu-row');
                    rows.forEach(function (row) {
                        const stockCell = row.querySelector('.menu-stock');
                        if (stockCell) {
                            const baseStock = parseInt(stockCell.dataset.stock || '0', 10) || 0;
                            stockCell.textContent = baseStock;
                        }
                    });
                }

                if (menuCardContainer) {
                    const cards = menuCardContainer.querySelectorAll('.menu-card-item');
                    cards.forEach(function (card) {
                        const stockTextEl = card.querySelector('.menu-stock-text');
                        if (stockTextEl) {
                            const menuId = card.dataset.menuId || '';
                            if (menuId && menuTableBody) {
                                const row = menuTableBody.querySelector('tr.menu-row[data-menu-id="' + menuId + '"]');
                                if (row) {
                                    const stockCell = row.querySelector('.menu-stock');
                                    if (stockCell) {
                                        const baseStock = parseInt(stockCell.dataset.stock || '0', 10) || 0;
                                        stockTextEl.textContent = baseStock + ' pcs';
                                    }
                                }
                            }
                        }
                    });
                }

                if (ringkasanList && ringkasanEmpty) {
                    ringkasanList.innerHTML = '';
                    ringkasanEmpty.classList.remove('d-none');
                }

                const totalHargaEl = document.getElementById('totalHarga');
                const diskonTotalEl = document.getElementById('diskonTotal');
                const totalBayarEl = document.getElementById('totalBayar');
                if (totalHargaEl) totalHargaEl.textContent = 'Rp 0';
                if (diskonTotalEl) diskonTotalEl.textContent = 'Rp 0';
                if (totalBayarEl) totalBayarEl.textContent = 'Rp 0';

                if (searchInput) {
                    searchInput.value = '';
                }
                if (categoryFilter) {
                    categoryFilter.value = '';
                }

                reorderMenus();
                filterMenu();
            }

            function setActiveView(view) {
                if (!tableViewContainer || !cardViewContainer) {
                    return;
                }

                currentView = view === 'card' ? 'card' : 'table';

                if (currentView === 'card') {
                    cardViewContainer.classList.remove('d-none');
                    tableViewContainer.classList.add('d-none');
                } else {
                    tableViewContainer.classList.remove('d-none');
                    cardViewContainer.classList.add('d-none');
                }

                const options = document.querySelectorAll('.menu-view-option');
                options.forEach(function (opt) {
                    opt.classList.toggle('active', opt.dataset.view === currentView);
                });

                if (viewDropdown) {
                    let activeOption = null;
                    options.forEach(function (opt) {
                        if (opt.classList.contains('active')) {
                            activeOption = opt;
                        }
                    });

                    if (activeOption) {
                        const icon = activeOption.querySelector('i');
                        const text = activeOption.textContent.trim();
                        viewDropdown.innerHTML = '';
                        if (icon) {
                            viewDropdown.appendChild(icon.cloneNode(true));
                            viewDropdown.appendChild(document.createTextNode(' ' + text));
                        } else {
                            viewDropdown.textContent = text;
                        }
                    }
                }

                syncNamesForCurrentView();
                recalcTotals();
            }

            function attachViewToggleHandlers() {
                const options = document.querySelectorAll('.menu-view-option');
                options.forEach(function (option) {
                    if (option.dataset.bound === '1') {
                        return;
                    }

                    option.dataset.bound = '1';

                    option.addEventListener('click', function (e) {
                        e.preventDefault();
                        const view = this.dataset.view || 'table';
                        setActiveView(view);
                    });
                });
            }

            // Toggle pilih menu (button plus/check)
            document.querySelectorAll('.btn-toggle-menu').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const menuId = this.dataset.menuId;
                    if (!menuId) {
                        return;
                    }
                    toggleMenuSelection(menuId);
                });
            });

            // Perubahan qty manual
            document.querySelectorAll('.qty-input').forEach(function (input) {
                input.addEventListener('input', function () {
                    const menuId = this.dataset.menuId;
                    if (!menuId) {
                        return;
                    }

                    const value = parseInt(this.value || '0', 10);
                    if (isNaN(value) || value <= 0) {
                        updateMenuState(menuId, false, 0);
                    } else {
                        updateMenuState(menuId, true, value);
                    }
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', filterMenu);
            }
            const searchButton = document.getElementById('menuSearchButton');
            if (searchButton && searchInput) {
                searchButton.addEventListener('click', function () {
                    recalcTotals();
                });
            }

            if (categoryFilter) {
                categoryFilter.addEventListener('change', filterMenu);
            }
            attachViewToggleHandlers();
            initializeMenuState();
            setActiveView('table');
            filterMenu();

            if (formTransaksi) {
                formTransaksi.addEventListener('submit', function (e) {
                    e.preventDefault();

                    if (!kasirIsOpen) {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('warning', 'Kasir tertutup', 'Silakan tekan tombol "Buka Kasir" terlebih dahulu sebelum menginput transaksi.');
                        } else {
                            alert('Kasir masih tertutup. Buka kasir dulu sebelum menyimpan transaksi.');
                        }
                        return;
                    }

                    if (ajaxErrorAlert) {
                        ajaxErrorAlert.classList.add('d-none');
                        ajaxErrorAlert.textContent = '';
                    }

                    // Jalankan validasi HTML5 (required, dsb) terlebih dahulu
                    if (formTransaksi && !formTransaksi.checkValidity()) {
                        formTransaksi.reportValidity();
                        return;
                    }

                    // Validasi ringan di sisi client sebelum preview
                    const errors = [];
                    const namaInput = document.getElementById('nama_pelanggan');
                    const noHpInput = document.getElementById('no_hp');
                    const activeQtyInputs = getActiveQtyInputs();

                    if (!activeQtyInputs.length) {
                        errors.push('Minimal pilih 1 menu.');
                    }

                    if (namaInput && !namaInput.value.trim()) {
                        errors.push('Nama pelanggan wajib diisi.');
                    }

                    const metode = metodePembayaranSelect ? metodePembayaranSelect.value : '';
                    if (!metode) {
                        errors.push('Metode pembayaran wajib dipilih.');
                    }

                    if (errors.length) {
                        if (ajaxErrorAlert) {
                            ajaxErrorAlert.textContent = errors.join(' ');
                            ajaxErrorAlert.classList.remove('d-none');
                        }
                        return;
                    }

                    // Preview: hitung ulang ringkasan dan tampilkan struk di modal tanpa menyimpan ke DB terlebih dahulu
                    recalcTotals();
                    renderStrukPreview();
                    if (modalStrukIdSpan) {
                        modalStrukIdSpan.textContent = '-';
                    }

                    if (typeof bootstrap !== 'undefined' && modalStrukEl) {
                        const modal = bootstrap.Modal.getOrCreateInstance(modalStrukEl);
                        modal.show();
                    }
                });
            }

            if (btnCetakStrukModal) {
                btnCetakStrukModal.addEventListener('click', function () {
                    if (lastStrukUrl) {
                        window.open(lastStrukUrl, '_blank');
                    }
                });
            }

            if (btnSelesaiTransaksiModal && modalStrukEl && formTransaksi) {
                btnSelesaiTransaksiModal.addEventListener('click', function () {
                    if (ajaxErrorAlert) {
                        ajaxErrorAlert.classList.add('d-none');
                        ajaxErrorAlert.textContent = '';
                    }

                    const formData = new FormData(formTransaksi);
                    const csrfTokenEl = document.querySelector('meta[name="csrf-token"]');
                    const csrfToken = csrfTokenEl ? csrfTokenEl.getAttribute('content') : '';

                    btnSelesaiTransaksiModal.disabled = true;

                    fetch(formTransaksi.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                        },
                        body: formData,
                    })
                        .then(async (response) => {
                            let data = null;
                            try {
                                data = await response.json();
                            } catch (error) {
                                // ignore parse error
                            }
                            return { ok: response.ok, status: response.status, data };
                        })
                        .then(({ ok, status, data }) => {
                            btnSelesaiTransaksiModal.disabled = false;

                            if (!ok) {
                                if (status === 422 && data && data.errors) {
                                    const messages = [];
                                    Object.keys(data.errors).forEach(function (field) {
                                        (data.errors[field] || []).forEach(function (msg) {
                                            messages.push(msg);
                                        });
                                    });

                                    if (ajaxErrorAlert && messages.length) {
                                        ajaxErrorAlert.textContent = messages.join(' ');
                                        ajaxErrorAlert.classList.remove('d-none');
                                    }
                                } else if (ajaxErrorAlert) {
                                    ajaxErrorAlert.textContent = (data && data.message) ? data.message : 'Terjadi kesalahan saat menyimpan transaksi.';
                                    ajaxErrorAlert.classList.remove('d-none');
                                }

                                return;
                            }

                            if (!data || !data.success || !data.data) {
                                if (ajaxErrorAlert) {
                                    ajaxErrorAlert.textContent = 'Terjadi kesalahan saat menyimpan transaksi.';
                                    ajaxErrorAlert.classList.remove('d-none');
                                }
                                return;
                            }

                            const idTransaksi = data.data.id_transaksi || '';
                            lastStrukUrl = data.data.struk_url || '';

                            if (modalStrukIdSpan) {
                                modalStrukIdSpan.textContent = idTransaksi;
                            }

                            // Data sudah tersimpan, form di-reset tanpa reload
                            resetTransaksiForm();

                            // Tutup modal struk
                            if (typeof bootstrap !== 'undefined' && modalStrukEl) {
                                const modalStruk = bootstrap.Modal.getOrCreateInstance(modalStrukEl);
                                modalStruk.hide();
                            }

                            // Tampilkan modal sukses global dengan ikon checklist animasi
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('success', 'Transaksi Berhasil', 'Transaksi berhasil disimpan.');
                            }
                        })
                        .catch(() => {
                            btnSelesaiTransaksiModal.disabled = false;
                            if (ajaxErrorAlert) {
                                ajaxErrorAlert.textContent = 'Terjadi kesalahan jaringan saat menyimpan transaksi.';
                                ajaxErrorAlert.classList.remove('d-none');
                            }
                        });
                });
            }

            if (resetButtonForm) {
                resetButtonForm.addEventListener('click', function () {
                    // Reset semua qty dan state
                    resetTransaksiForm();
                });
            }
        });
    </script>
@endpush
