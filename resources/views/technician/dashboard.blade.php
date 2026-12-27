@extends('layouts.app')
@section('title', 'Dashboard Teknisi — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Ruang Kerja Teknisi</span>
            <h1>Orderan Lapangan</h1>
            <p>Pantau pekerjaan aktif Anda dan ambil orderan baru yang tersedia.</p>
        </div>
        <div class="panel-actions">
            <a href="{{ route('teknisi.report') }}" class="btn soft small">Gaji &amp; Laporan</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert success" style="margin-bottom:22px">{{ session('success') }}</div>
    @endif

    <div class="tech-layout">
        <div>
            <div class="section-heading">
                <h2>Orderan Saya</h2>
                <span class="section-count">{{ $mine->count() }} aktif</span>
            </div>
            <div class="tech-stack">
                @forelse($mine as $order)
                    @include('technician.partials.order-card', ['order' => $order, 'mine' => true])
                @empty
                    <div class="empty-state">Belum ada orderan aktif. Ambil order dari daftar tersedia di samping.</div>
                @endforelse
            </div>
        </div>

        <div>
            <div class="section-heading">
                <h2>Order Tersedia</h2>
                <span class="section-count">{{ $open->count() }} terbuka</span>
            </div>
            <div class="tech-stack">
                @forelse($open as $order)
                    @include('technician.partials.order-card', ['order' => $order, 'mine' => false])
                @empty
                    <div class="empty-state">Tidak ada order tersedia saat ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-order-map]').forEach(el => {
        const lat = Number(el.dataset.lat), lng = Number(el.dataset.lng);
        if (!lat || !lng) return;
        const map = L.map(el.id, {
            zoomControl: false,
            scrollWheelZoom: false,
            doubleClickZoom: false,
            boxZoom: false,
            keyboard: false,
            dragging: false,
            touchZoom: false
        }).setView([lat, lng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map);
    });
});
</script>
@endsection
