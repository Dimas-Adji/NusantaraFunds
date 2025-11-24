@php
    use Illuminate\Support\Str;
@endphp

@forelse ($menuList as $menu)
    <div class="col-xl-3 col-lg-4 col-md-6 col-12">
        <div class="card h-100 border-0 shadow-sm menu-card">
            <div class="card-img-top position-relative" style="height: 180px; overflow: hidden;">
                @php
                    $fotoUrl = $menu->foto_menu_url ?? null;
                @endphp
                <img
                    src="{{ $fotoUrl ?? asset('images/default-menu.png') }}"
                    class="card-img h-100 w-100 object-fit-cover"
                    style="object-fit: cover;"
                    alt="{{ $menu->nama_menu }}">
                <div class="position-absolute top-0 end-0 m-2">
                    @php
                        if ($menu->stok <= 0) {
                            $stockStatus = 'Habis';
                            $stockClass = 'bg-danger';
                        } elseif ($menu->stok <= 5) {
                            $stockStatus = 'Rendah';
                            $stockClass = 'bg-warning text-dark';
                        } else {
                            $stockStatus = 'Tersedia';
                            $stockClass = 'bg-success';
                        }
                    @endphp
                    <span class="badge px-2 py-1 {{ $stockClass }}">{{ $stockStatus }}</span>
                </div>
            </div>
            <div class="card-body d-flex flex-column">
                <div class="mb-2">
                    <h6 class="card-title mb-1" style="color: #2c3e50; min-height: 40px;">
                        {{ $menu->nama_menu }}
                    </h6>
                    <span
                        class="badge px-2 py-1 mb-2"
                        style="background: linear-gradient(135deg, #ecf0f1 0%, #d5dbdb 100%); color: #2c3e50;">
                        {{ optional($menu->kategori)->nama_kategori ?? '-' }}
                    </span>
                </div>
                <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold" style="color: #f39c12;">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </span>
                        <small style="color: #3498db;">
                            {{ $menu->stok }} pcs
                        </small>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a
                            href="{{ route('manajer.menu.show', $menu) }}"
                            class="btn btn-sm btn-info"
                            title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a
                            href="{{ route('manajer.menu.edit', $menu) }}"
                            class="btn btn-sm btn-warning"
                            title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form
                            method="POST"
                            action="{{ route('manajer.menu.destroy', $menu) }}"
                            class="d-inline form-delete-menu">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12 text-center py-5">
        <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
        <p class="text-muted mb-0">Belum ada data menu.</p>
    </div>
@endforelse
