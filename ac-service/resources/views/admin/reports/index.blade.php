@extends('layouts.app')
@section('title', 'Laporan Pendapatan')

@section('content')
@php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $totalStatus = max(1, $byStatus->sum('count'));
    $maxService = max(1, $byService->max('revenue') ?? 0);
@endphp

<div class="page-head">
    <div>
        <h1>Laporan Pendapatan</h1>
        <p>{{ $range }} &middot; dibandingkan dengan {{ $periodLabel }} sebelumnya</p>
    </div>
    {{-- Filter periode --}}
    <nav class="filter-chips" aria-label="Pilih periode">
        @foreach($periods as $k => $name)
            <a href="{{ route('admin.reports.index', ['periode' => $k]) }}"
               class="{{ $periodKey === $k ? 'active' : '' }}">{{ $name }}</a>
        @endforeach
    </nav>
</div>

{{-- Ringkasan --}}
<div class="stat-row report-stats">
    <div class="stat dk">
        <small>Pendapatan</small>
        <b>{{ $rp($summary['revenue']) }}</b>
        @include('admin.reports._delta', ['value' => $summary['revenue_delta'], 'dark' => true])
    </div>
    <div class="stat">
        <small>Pesanan masuk</small>
        <b>{{ $summary['orders'] }}</b>
        @include('admin.reports._delta', ['value' => $summary['orders_delta'], 'dark' => false])
    </div>
    <div class="stat">
        <small>Rata-rata per transaksi</small>
        <b>{{ $rp($summary['avg']) }}</b>
        <span class="delta">{{ $summary['paid_count'] }} pembayaran lunas</span>
    </div>
    <div class="stat {{ $summary['pending_count'] > 0 ? 'hot' : '' }}">
        <small>Menunggu verifikasi</small>
        <b>{{ $summary['pending_count'] }}</b>
        <span class="delta">{{ $rp($summary['pending_amount']) }} belum dihitung</span>
    </div>
</div>

<div class="row g-3">
    {{-- Grafik pendapatan --}}
    <div class="col-lg-8">
        <section class="app-card h-100">
            <div class="chart-head">
                <div>
                    <h2 class="section-title mb-0">Pendapatan</h2>
                    <p class="chart-sub">Pembayaran yang sudah diterima admin, per {{ str_contains($periodKey, 'h') ? 'hari' : 'bulan' }}</p>
                </div>
                <button class="btn btn-sm btn-light-soft" type="button" data-bs-toggle="collapse"
                        data-bs-target="#revenueTable" aria-expanded="false" aria-controls="revenueTable">
                    <i class="bi bi-table"></i> Tabel
                </button>
            </div>
            <div class="chart-box">
                <canvas id="revenueChart" role="img" aria-label="Grafik pendapatan per periode"></canvas>
            </div>

            {{-- Tampilan tabel dari data yang sama --}}
            <div class="collapse" id="revenueTable">
                <div class="table-responsive mt-3">
                    <table class="table table-sm align-middle report-table">
                        <thead><tr><th>Periode</th><th class="text-end">Pesanan masuk</th><th class="text-end">Pendapatan</th></tr></thead>
                        <tbody>
                        @foreach($series as $row)
                            <tr>
                                <td>{{ $row['label'] }}</td>
                                <td class="text-end">{{ $row['orders'] }}</td>
                                <td class="text-end">{{ $rp($row['revenue']) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot><tr><th>Total</th><th class="text-end">{{ $summary['orders'] }}</th><th class="text-end">{{ $rp($summary['revenue']) }}</th></tr></tfoot>
                    </table>
                </div>
            </div>
        </section>
    </div>

    {{-- Pendapatan per layanan --}}
    <div class="col-lg-4">
        <section class="app-card h-100">
            <h2 class="section-title mb-0">Per layanan</h2>
            <p class="chart-sub">Sumber pendapatan periode ini</p>

            @forelse($byService as $s)
                <div class="hbar" title="{{ $s['name'] }}: {{ $rp($s['revenue']) }} dari {{ $s['count'] }} pembayaran">
                    <div class="hbar-top">
                        <span>{{ $s['name'] }}</span>
                        <b>{{ $rp($s['revenue']) }}</b>
                    </div>
                    <div class="hbar-track">
                        <div class="hbar-fill" style="width: {{ max(2, $s['revenue'] / $maxService * 100) }}%"></div>
                    </div>
                    <small>{{ $s['count'] }} pembayaran &middot; {{ $summary['revenue'] ? round($s['revenue'] / $summary['revenue'] * 100) : 0 }}%</small>
                </div>
            @empty
                <div class="chart-empty"><i class="bi bi-bar-chart"></i>Belum ada pendapatan pada periode ini.</div>
            @endforelse
        </section>
    </div>

    {{-- Grafik jumlah pesanan --}}
    <div class="col-lg-8">
        <section class="app-card h-100">
            <h2 class="section-title mb-0">Pesanan masuk</h2>
            <p class="chart-sub">Jumlah pesanan yang dibuat pelanggan</p>
            <div class="chart-box chart-box-sm">
                <canvas id="ordersChart" role="img" aria-label="Grafik jumlah pesanan per periode"></canvas>
            </div>
        </section>
    </div>

    {{-- Komposisi status pesanan --}}
    <div class="col-lg-4">
        <section class="app-card h-100">
            <h2 class="section-title mb-0">Status pesanan</h2>
            <p class="chart-sub">Dari {{ $summary['orders'] }} pesanan periode ini</p>

            @if($summary['orders'] > 0)
                <div class="seg-bar" role="img"
                     aria-label="@foreach($byStatus as $st){{ $st['name'] }} {{ $st['count'] }}{{ $loop->last ? '' : ', ' }}@endforeach">
                    @foreach($byStatus as $st)
                        @if($st['count'] > 0)
                            @php $pct = round($st['count'] / $totalStatus * 100); @endphp
                            <div class="seg seg-{{ $st['key'] }}" style="flex: {{ $st['count'] }}"
                                 title="{{ $st['name'] }}: {{ $st['count'] }} pesanan ({{ $pct }}%)">
                                @if($pct >= 15)<span>{{ $pct }}%</span>@endif
                            </div>
                        @endif
                    @endforeach
                </div>
                <ul class="seg-legend">
                    @foreach($byStatus as $st)
                        <li>
                            <span class="dot seg-{{ $st['key'] }}"></span>
                            {{ $st['name'] }}
                            <b>{{ $st['count'] }}</b>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="chart-empty"><i class="bi bi-pie-chart"></i>Belum ada pesanan pada periode ini.</div>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
    const series = @json($series);
    const labels = series.map(r => r.label);

    const NAVY = '#123a7c', NAVY_DARK = '#0b2a5b', GRID = '#e9edf4', INK = '#14213d', MUTED = '#7a869f';

    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    // Ringkas untuk sumbu: Rp 500 rb, Rp 1,2 jt
    const rupiahShort = n => {
        if (n >= 1e6) return 'Rp ' + (n / 1e6).toLocaleString('id-ID', {maximumFractionDigits: 1}) + ' jt';
        if (n >= 1e3) return 'Rp ' + (n / 1e3).toLocaleString('id-ID', {maximumFractionDigits: 0}) + ' rb';
        return 'Rp ' + n;
    };

    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = MUTED;

    const tooltip = {
        backgroundColor: '#fff',
        titleColor: INK, bodyColor: INK,
        borderColor: GRID, borderWidth: 1,
        padding: 12, cornerRadius: 12, displayColors: false,
        titleFont: {weight: '600'}, bodyFont: {weight: '700', size: 13},
    };
    const axes = (fmt, stepInt) => ({
        x: {grid: {display: false}, border: {color: GRID}, ticks: {maxRotation: 0, autoSkipPadding: 12}},
        y: {
            beginAtZero: true, grace: '10%',
            grid: {color: GRID}, border: {display: false},
            ticks: {callback: fmt, maxTicksLimit: 5, precision: stepInt ? 0 : undefined},
        },
    });

    // Pendapatan: kolom tipis, ujung atas membulat
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {labels, datasets: [{
            label: 'Pendapatan',
            data: series.map(r => r.revenue),
            backgroundColor: NAVY, hoverBackgroundColor: NAVY_DARK,
            borderRadius: {topLeft: 4, topRight: 4}, borderSkipped: 'start',
            maxBarThickness: 24, categoryPercentage: .7,
        }]},
        options: {
            maintainAspectRatio: false,
            interaction: {mode: 'index', intersect: false},
            plugins: {
                legend: {display: false},
                tooltip: {...tooltip, callbacks: {
                    label: c => rupiah(c.parsed.y),
                    afterLabel: c => series[c.dataIndex].orders + ' pesanan masuk',
                }},
            },
            scales: axes(rupiahShort, false),
        },
    });

    // Pesanan masuk: garis untuk tren bulanan, batang untuk hitungan harian
    const daily = @json(str_ends_with($periodKey, 'h'));
    const ordersData = series.map(r => r.orders);
    new Chart(document.getElementById('ordersChart'), {
        type: daily ? 'bar' : 'line',
        data: {labels, datasets: [daily ? {
            label: 'Pesanan',
            data: ordersData,
            backgroundColor: NAVY, hoverBackgroundColor: NAVY_DARK,
            borderRadius: {topLeft: 4, topRight: 4}, borderSkipped: 'start',
            maxBarThickness: 24, categoryPercentage: .7,
        } : {
            label: 'Pesanan',
            data: ordersData,
            borderColor: NAVY, borderWidth: 2,
            backgroundColor: 'rgba(18, 58, 124, .10)', fill: true,
            cubicInterpolationMode: 'monotone', borderJoinStyle: 'round', borderCapStyle: 'round',
            pointRadius: 4, pointHoverRadius: 6,
            pointBackgroundColor: NAVY, pointBorderColor: '#fff', pointBorderWidth: 2,
        }]},
        options: {
            maintainAspectRatio: false,
            interaction: {mode: 'index', intersect: false},
            plugins: {
                legend: {display: false},
                tooltip: {...tooltip, callbacks: {label: c => c.parsed.y + ' pesanan'}},
            },
            scales: axes(v => v, true),
        },
    });
})();
</script>
@endpush
