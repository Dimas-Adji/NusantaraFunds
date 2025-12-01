@extends('layouts.dashboard')

@section('title', 'Rekap Laba Rugi Manajer')

@php($activePage = 'Rekap Laba Rugi')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-balance-scale me-2"></i>Rekap Laba Rugi
                </h4>
                @if ($periodeLabel)
                    <span class="badge bg-primary text-white rounded-pill">
                        Periode: {{ $periodeLabel }}
                    </span>
                @endif
            </div>
        </div>

        @if (!$tanggalAwal || !$tanggalAkhir)
            <div class="row mb-3">
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        Tidak ada data rekap laba rugi. Silakan pilih periode rekap dari halaman <strong>Laporan Keuangan</strong>.
                    </div>
                </div>
            </div>
        @endif

        @if ($tanggalAwal && $tanggalAkhir)
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
                        <div class="card-body">
                            <h5 class="card-title mb-3"><i class="fas fa-list me-2"></i>Rincian Pendapatan &amp; Pengeluaran ({{ $tanggalAwal }} s.d. {{ $tanggalAkhir }})</h5>

                            @if ($rows->isEmpty())
                                <div class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Tidak ada data pendapatan/pengeluaran pada periode ini.</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-striped align-middle mb-0">
                                        <thead>
                                        <tr>
                                            <th style="width: 140px;">Tanggal</th>
                                            <th>Pendapatan</th>
                                            <th class="text-end">Jumlah Pendapatan</th>
                                            <th>Pengeluaran</th>
                                            <th class="text-end">Jumlah Pengeluaran</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($row['tanggal'])->format('d-m-Y') }}</td>
                                                <td>{{ $row['pendapatan_keterangan'] ?? '-' }}</td>
                                                <td class="text-end">
                                                    @if (!is_null($row['pendapatan_jumlah']))
                                                        <span class="text-success">Rp {{ number_format($row['pendapatan_jumlah'], 0, ',', '.') }}</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ $row['pengeluaran_keterangan'] ?? '-' }}</td>
                                                <td class="text-end">
                                                    @if (!is_null($row['pengeluaran_jumlah']))
                                                        <span class="text-danger">Rp {{ number_format($row['pengeluaran_jumlah'], 0, ',', '.') }}</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row mt-3 pt-3 border-top">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="d-flex justify-content-between">
                                            <span class="fw-semibold text-success">Total Pendapatan</span>
                                            <span class="fw-semibold text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mt-2 mt-md-0">
                                        <div class="d-flex justify-content-between">
                                            <span class="fw-semibold text-danger">Total Pengeluaran</span>
                                            <span class="fw-semibold text-danger">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.4s;">
                        <div class="card-body">
                            <h5 class="card-title mb-3"><i class="fas fa-users me-2"></i>Rincian Gaji Karyawan ({{ $periodeLabel ?? '-' }})</h5>

                            @if ($gajiList->isEmpty())
                                <div class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada data gaji untuk bulan ini.</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-striped align-middle mb-0">
                                        <thead>
                                        <tr>
                                            <th style="width: 60px;">No</th>
                                            <th>Karyawan</th>
                                            <th>Jabatan</th>
                                            <th class="text-end">Gaji Pokok</th>
                                            <th class="text-end">Tunjangan</th>
                                            <th class="text-end">Total Bonus</th>
                                            <th class="text-end">Total Potongan</th>
                                            <th class="text-end">Gaji Bersih</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($gajiList as $index => $gaji)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="fw-semibold">{{ $gaji->karyawan->nama ?? '-' }}</div>
                                                    <div class="small text-muted">ID: {{ $gaji->karyawan->id_karyawan ?? '-' }}</div>
                                                </td>
                                                <td>{{ $gaji->karyawan->jabatan->nama_jabatan ?? '-' }}</td>
                                                <td class="text-end">Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
                                                <td class="text-end">Rp {{ number_format($gaji->tunjangan, 0, ',', '.') }}</td>
                                                <td class="text-end text-success">Rp {{ number_format($gaji->total_bonus, 0, ',', '.') }}</td>
                                                <td class="text-end text-danger">Rp {{ number_format($gaji->total_potongan, 0, ',', '.') }}</td>
                                                <td class="text-end fw-semibold">Rp {{ number_format($gaji->gaji_bersih, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row mt-3 pt-3 border-top">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="d-flex justify-content-between">
                                            <span class="fw-semibold text-info">Total Gaji Karyawan</span>
                                            <span class="fw-semibold text-info">Rp {{ number_format($totalGaji, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mt-3">
                <div class="col-12">
                    <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.5s;">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-calculator me-2"></i>Rekap Akhir Laba / Rugi
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                    <tr>
                                        <td class="w-50">Total Pendapatan</td>
                                        <td class="text-end fw-semibold">
                                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Total Pengeluaran (tanpa gaji)</td>
                                        <td class="text-end fw-semibold text-danger">
                                            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Total Gaji Karyawan</td>
                                        <td class="text-end fw-semibold text-info">
                                            Rp {{ number_format($totalGaji, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @php($isPositive = $labaRugi >= 0)
                                    <tr class="{{ $isPositive ? 'table-success' : 'table-danger' }}">
                                        <td class="fw-semibold">{{ $isPositive ? 'Laba Bersih' : 'Rugi Bersih' }}</td>
                                        <td class="text-end fw-bold {{ $isPositive ? 'text-success' : 'text-danger' }}">
                                            Rp {{ number_format($labaRugi, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            @if ($labaRugi > 0 && $pembagianLaba)
                <div class="row g-3 mt-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.6s;">
                            <div class="card-body">
                                <h5 class="card-title mb-3">
                                    <i class="fas fa-chart-pie me-2"></i>Pembagian Laba Bersih
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                        <tr>
                                            <td class="w-50">Owner</td>
                                            <td class="text-end" style="max-width: 160px;">
                                                <div class="input-group input-group-sm justify-content-end">
                                                    <input type="number"
                                                           name="owner_persen"
                                                           form="rekapLabaRugiForm"
                                                           class="form-control form-control-sm text-end"
                                                           min="0"
                                                           max="100"
                                                           step="0.01"
                                                           value="{{ ($pembagianLaba['owner_persen'] ?? 0) * 100 }}">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold text-success">
                                                Rp {{ number_format($pembagianLaba['untuk_owner'] ?? 0, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Manajer</td>
                                            <td class="text-end" style="max-width: 160px;">
                                                <div class="input-group input-group-sm justify-content-end">
                                                    <input type="number"
                                                           name="manajer_persen"
                                                           form="rekapLabaRugiForm"
                                                           class="form-control form-control-sm text-end"
                                                           min="0"
                                                           max="100"
                                                           step="0.01"
                                                           value="{{ ($pembagianLaba['manajer_persen'] ?? 0) * 100 }}">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold text-success">
                                                Rp {{ number_format($pembagianLaba['untuk_manajer'] ?? 0, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Cadangan</td>
                                            <td class="text-end" style="max-width: 160px;">
                                                <div class="input-group input-group-sm justify-content-end">
                                                    <input type="number"
                                                           name="cadangan_persen"
                                                           form="rekapLabaRugiForm"
                                                           class="form-control form-control-sm text-end"
                                                           min="0"
                                                           max="100"
                                                           step="0.01"
                                                           value="{{ ($pembagianLaba['cadangan_persen'] ?? 0) * 100 }}">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold text-success">
                                                Rp {{ number_format($pembagianLaba['untuk_cadangan'] ?? 0, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Modal Bahan (Pembelian Besok)</td>
                                            <td class="text-end" style="max-width: 160px;">
                                                <div class="input-group input-group-sm justify-content-end">
                                                    <input type="number"
                                                           name="modal_bahan_persen"
                                                           form="rekapLabaRugiForm"
                                                           class="form-control form-control-sm text-end"
                                                           min="0"
                                                           max="100"
                                                           step="0.01"
                                                           value="{{ ($pembagianLaba['modal_bahan_persen'] ?? 0) * 100 }}">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold text-success">
                                                Rp {{ number_format($pembagianLaba['untuk_modal_bahan'] ?? 0, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="small text-muted mb-0 mt-2">
                                    Bagian modal bahan disiapkan untuk pembelian bahan baku periode berikutnya.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row g-3 mt-3">
                <div class="col-12">
                    <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.7s;">
                        <div class="card-body text-center">
                            <form id="rekapLabaRugiForm" method="POST" action="{{ route('manajer.rekap-laba-rugi.store') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="tanggal_awal" value="{{ $tanggalAwal }}">
                                <input type="hidden" name="tanggal_akhir" value="{{ $tanggalAkhir }}">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save me-2"></i> Simpan Rekap &amp; Pembagian Laba
                                </button>
                            </form>
                            <a href="{{ route('manajer.laporan-keuangan.index') }}" class="btn btn-outline-secondary ms-2 px-4">
                                <i class="fas fa-arrow-left me-2"></i> Kembali ke Laporan Keuangan
                            </a>
                            <p class="small text-muted mt-2 mb-0">
                                Data rekap dan pembagian laba hanya akan tersimpan setelah tombol simpan ditekan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const labaRugi = {{ $labaRugi ?? 0 }};
    const form = document.getElementById('rekapLabaRugiForm');
    
    if (!form || labaRugi <= 0) return;
});
</script>
@endpush
