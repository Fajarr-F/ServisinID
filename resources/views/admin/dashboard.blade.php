@extends('layouts.app')
@section('title', 'Admin Dashboard — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Panel Admin</span>
            <h1>Ringkasan Operasional</h1>
            <p>Pantau alur pesanan, pendapatan usaha, dan performa teknisi bulan ini.</p>
        </div>
        <div class="panel-actions">
            <a href="{{ route('admin.incoming') }}" class="btn soft small">Order Masuk ({{ $counts['pending'] ?? 0 }})</a>
            <a href="{{ route('admin.workshop') }}" class="btn primary small">Pengecekan ({{ $counts['workshop_check'] ?? 0 }})</a>
        </div>
    </div>

    <div class="metrics-hero">
        <div class="metric-feature is-dark">
            <span>Omzet bulan ini</span>
            <b>Rp {{ number_format($turnover, 0, ',', '.') }}</b>
        </div>
        <div class="metric-feature is-sage">
            <span>Bagian usaha (30%)</span>
            <b>Rp {{ number_format($company, 0, ',', '.') }}</b>
        </div>
        <div class="metric-feature is-sand">
            <span>Order selesai</span>
            <b>{{ $counts['completed'] ?? 0 }}</b>
        </div>
    </div>

    <div class="status-strip">
        @foreach($counts as $status => $count)
            <div class="status-strip-item">
                <span>{{ str_replace('_', ' ', ucwords($status, '_')) }}</span>
                <b>{{ $count }}</b>
            </div>
        @endforeach
    </div>

    <div class="dashboard-grid">
        <article class="surface-card">
            <div class="surface-card-head">
                <h2>Tren Omzet &amp; Bagi Hasil</h2>
                <span class="surface-card-sub">6 bulan terakhir</span>
            </div>
            <div class="chart-height"><canvas id="trendChart"></canvas></div>
        </article>
        <article class="surface-card">
            <div class="surface-card-head">
                <h2>Distribusi Status</h2>
                <span class="surface-card-sub">Seluruh order</span>
            </div>
            <div class="doughnut-height"><canvas id="statusChart"></canvas></div>
        </article>
    </div>

    <div class="dashboard-grid-bottom">
        <article class="surface-card">
            <div class="surface-card-head">
                <h2>Layanan Paling Banyak Diorder</h2>
                <span class="surface-card-sub">Berdasarkan jumlah order</span>
            </div>
            <div class="horizontal-height"><canvas id="serviceChart"></canvas></div>
        </article>
        <article class="surface-card">
            <div class="surface-card-head">
                <h2>Performa Teknisi</h2>
                <span class="surface-card-sub">Selesai bulan ini</span>
            </div>
            <ul class="rank-list">
                @forelse($technicianPerformance as $tech)
                    <li class="rank-item">
                        <span class="rank-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="rank-name">{{ $tech['name'] }}</span>
                        <span class="rank-count">{{ $tech['completed'] }} job</span>
                    </li>
                @empty
                    <li class="muted" style="padding:12px 0">Belum ada data teknisi.</li>
                @endforelse
            </ul>
        </article>
    </div>
</section>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const trend = @json($monthlyTrend);
    const status = @json($statusDistribution);
    const services = @json($popularServices);

    const rupiah = value => 'Rp ' + Number(value).toLocaleString('id-ID');
    const tooltip = {
        callbacks: {
            label(context) {
                return (context.dataset.label ? context.dataset.label + ': ' : '') + rupiah(context.parsed.y ?? context.parsed);
            }
        }
    };

    Chart.defaults.font.family = "'Inter', -apple-system, sans-serif";
    Chart.defaults.color = '#66726d';

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trend.map(row => row.label),
            datasets: [
                {
                    label: 'Bagian Usaha (30%)',
                    data: trend.map(row => row.company_fee),
                    borderColor: '#0d6e52',
                    backgroundColor: 'rgba(13, 110, 82, 0.1)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3
                },
                {
                    label: 'Komisi Teknisi (70%)',
                    data: trend.map(row => row.technician_fee),
                    borderColor: '#c96f32',
                    backgroundColor: 'rgba(201, 111, 50, 0.08)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8 } },
                tooltip
            },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: 'rgba(20,33,29,0.06)' }, ticks: { callback: value => rupiah(value) } }
            }
        }
    });

    const statusLabels = ['pending', 'open', 'on_progress', 'workshop_check', 'repairing', 'completed', 'returned', 'cancelled'];
    const statusColors = ['#d9982b', '#3b82a6', '#7c6bb0', '#2b9aa0', '#b85c82', '#0d6e52', '#8a9692', '#b42318'];
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels.map(label => label.replace('_', ' ')),
            datasets: [{
                data: statusLabels.map(label => status[label] ?? 0),
                backgroundColor: statusColors,
                borderWidth: 3,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '66%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } },
                tooltip: {
                    callbacks: {
                        label(context) { return context.label + ': ' + context.parsed + ' order'; }
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('serviceChart'), {
        type: 'bar',
        data: {
            labels: services.map(row => row.name),
            datasets: [{
                label: 'Jumlah Order',
                data: services.map(row => row.total),
                backgroundColor: '#14211d',
                hoverBackgroundColor: '#0d6e52',
                borderRadius: 6,
                barThickness: 22
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, grid: { color: 'rgba(20,33,29,0.06)' }, ticks: { precision: 0 } },
                y: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection
