@extends('layouts.app')
@section('title', 'Order Masuk — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Antrean Admin</span>
            <h1>Order Masuk</h1>
            <p>Tinjau detail lokasi dan keluhan pelanggan sebelum meneruskan order ke teknisi.</p>
        </div>
        <span class="section-count">{{ $orders->count() }} menunggu</span>
    </div>

    @if(session('success'))
        <div class="alert success" style="margin-bottom:20px">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="empty-state">Tidak ada order baru yang menunggu diteruskan saat ini.</div>
    @else
        <div class="order-feed">
            @foreach($orders as $order)
                <article class="order-row {{ $order->latitude ? '' : 'no-map' }}">
                    <div>
                        <div class="order-meta-top">
                            <span class="order-code">{{ $order->order_code }}</span>
                            <span class="status-pill is-pending">Menunggu</span>
                        </div>
                        <h3>{{ $order->customer_name }}</h3>
                        <div class="order-service">{{ $order->service->name }}</div>
                        <p class="order-detail"><strong>Alamat:</strong> {{ $order->address }}</p>
                        @if($order->complaint)
                            <p class="order-detail"><strong>Keluhan:</strong> {{ $order->complaint }}</p>
                        @endif
                        <div class="order-row-actions">
                            <form method="post" action="{{ route('admin.orders.forward', $order) }}">
                                @csrf
                                <button class="btn primary">Teruskan ke Teknisi</button>
                            </form>
                        </div>
                    </div>

                    @if($order->latitude)
                        <div>
                            <div id="map-{{ $order->id }}" class="map-small"></div>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const points = @json($orders->map(fn ($o) => ['id' => $o->id, 'lat' => (float) $o->latitude, 'lng' => (float) $o->longitude])->all());
    points.forEach(o => {
        if (o.lat && o.lng) {
            const m = createMap('map-' + o.id, o.lat, o.lng, 15);
            L.marker([o.lat, o.lng]).addTo(m);
        }
    });
});
</script>
@endsection
