@if ($rows->isEmpty())
    <div class="text-center py-4">
        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
        <p class="text-muted mb-0">Tidak ada data untuk filter yang dipilih.</p>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
            <tr>
                <th style="width: 60px;">No</th>
                <th>Tanggal</th>
                <th>Keuangan</th>
                <th class="text-end">Jumlah</th>
                <th class="text-end">Total</th>
                <th class="text-end">Laba / Rugi</th>
                <th style="width: 80px;">Detail</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($rows as $index => $row)
                @php($isPositiveRow = $row['laba_rugi'] >= 0)
                <tr>
                    <td rowspan="2" class="align-middle text-center">{{ $rows->firstItem() + $index }}</td>
                    <td rowspan="2" class="align-middle">{{ \Carbon\Carbon::parse($row['tanggal'])->toDateString() }}</td>
                    <td class="text-success fw-semibold">Pendapatan</td>
                    <td class="text-end">{{ $row['pendapatan']['jumlah'] }}</td>
                    <td class="text-end text-success">Rp {{ number_format($row['pendapatan']['total'], 0, ',', '.') }}</td>
                    <td rowspan="2" class="align-middle text-end fw-bold {{ $isPositiveRow ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format($row['laba_rugi'], 0, ',', '.') }}
                    </td>
                    <td rowspan="2" class="align-middle text-center">
                        <a href="{{ route('manajer.laporan-keuangan.show', $row['tanggal']) }}" 
                           class="btn btn-sm btn-outline-primary" 
                           title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td class="text-danger fw-semibold">Pengeluaran</td>
                    <td class="text-end">{{ $row['pengeluaran']['jumlah'] }}</td>
                    <td class="text-end text-danger">Rp {{ number_format($row['pengeluaran']['total'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
