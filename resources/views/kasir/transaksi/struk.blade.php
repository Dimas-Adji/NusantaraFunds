<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi {{ $transaksi->id_transaksi }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .struk-container {
            max-width: 320px;
            margin: 0 auto;
            padding: 10px;
        }
        .divider {
            border-top: 1px dashed #ccc;
            margin: 6px 0;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .small { font-size: 12px; }
        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 12px; }
        .d-flex { display: flex; }
        .justify-content-between { justify-content: space-between; }
    </style>
</head>
<body>
<div class="struk-container">
    <div class="text-center mb-2">
        <h4 class="mb-1">NusantaraFunds</h4>
        <p class="mb-1 small">
            {{ optional($transaksi->tanggal)->format('d/m/Y H:i') }}
        </p>
        <p class="mb-1">
            Kasir: {{ $transaksi->kasir->full_name ?? '-' }}
        </p>
        <p class="mb-1 small">No. Transaksi: #{{ $transaksi->id_transaksi }}</p>
    </div>

    <div class="divider mb-2"></div>

    <div class="mb-2">
        <div class="d-flex justify-content-between">
            <span class="fw-bold">Pelanggan:</span>
            <span>{{ $transaksi->pelanggan->nama_pelanggan ?? 'Tanpa Nama' }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span class="fw-bold">No. HP:</span>
            <span>{{ $transaksi->pelanggan->no_hp ?? '-' }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span class="fw-bold">Metode Bayar:</span>
            <span>{{ strtoupper($transaksi->metode_pembayaran) }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span class="fw-bold">Status:</span>
            <span>{{ ucfirst($transaksi->status_pembayaran) }}</span>
        </div>
    </div>

    <div class="divider mb-2"></div>

    <div class="mb-2">
        @php($totalDiskonMenu = 0)
        @foreach ($transaksi->details as $detail)
            @php($totalDiskonMenu += $detail->diskon_menu)
            <div class="d-flex justify-content-between mb-1">
                <div>
                    <span>{{ $detail->menu->nama_menu ?? '-' }}</span>
                    <div class="small">
                        {{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                        @if ($detail->diskon_menu > 0)
                            <span class="small">(-Rp {{ number_format($detail->diskon_menu, 0, ',', '.') }})</span>
                        @endif
                    </div>
                </div>
                <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
    </div>

    <div class="divider mb-2"></div>

    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <span>Total Harga:</span>
            <span>Rp {{ number_format($transaksi->total_sebelum_diskon, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Diskon Menu:</span>
            <span>-Rp {{ number_format($totalDiskonMenu, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Diskon Total:</span>
            <span>-Rp {{ number_format($transaksi->diskon_total, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between fw-bold">
            <span>Total Bayar:</span>
            <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="divider mb-2"></div>

    <div class="text-center small">
        <p class="mb-1">Terima kasih telah berbelanja</p>
        <p class="mb-0">Struk ini sebagai bukti pembayaran yang sah</p>
    </div>
</div>

@if (! request()->boolean('embed'))
    <script>
        window.print();
    </script>
@endif
</body>
</html>
