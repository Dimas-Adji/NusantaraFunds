@if ($rows->isNotEmpty())
    <div class="card-body">
        <div style="height: 280px;">
            <canvas id="laporanKeuanganChart"></canvas>
        </div>
    </div>
@else
    <div class="card-body">
        <div style="height: 280px; display: flex; align-items: center; justify-content: center;">
            <div class="text-center">
                <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">Tidak ada data untuk grafik.</p>
            </div>
        </div>
    </div>
@endif
