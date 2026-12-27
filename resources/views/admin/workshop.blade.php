@extends('layouts.app')
@section('title', 'Pengecekan Harian — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Workshop</span>
            <h1>Pengecekan Harian</h1>
            <p>Konfirmasi estimasi biaya perangkat yang dibawa pulang kepada pelanggan via WhatsApp.</p>
        </div>
        <span class="section-count">{{ $orders->count() }} dalam pengecekan</span>
    </div>

    @if(session('success'))
        <div class="alert success" style="margin-bottom:20px">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="empty-state">Tidak ada perangkat yang sedang menunggu konfirmasi estimasi.</div>
    @else
        <div class="order-feed">
            @foreach($orders as $order)
                <article class="order-row no-map">
                    <div>
                        <div class="order-meta-top">
                            <span class="order-code">{{ $order->order_code }}</span>
                            <span class="status-pill is-workshop_check">Workshop Check</span>
                        </div>
                        <h3>{{ $order->customer_name }}</h3>
                        <div class="order-service">{{ $order->service->name }}</div>
                        <p class="order-detail"><strong>Laporan kerusakan:</strong> {{ $order->damage_report }}</p>
                        <div class="order-kv">
                            <div>
                                <small>Estimasi Pengerjaan</small>
                                <strong>{{ $order->estimated_duration }}</strong>
                            </div>
                            <div>
                                <small>Estimasi Biaya</small>
                                <strong class="tabular">Rp {{ number_format($order->workshop_estimate_price, 0, ',', '.') }}</strong>
                            </div>
                            @if($order->technician)
                                <div>
                                    <small>Teknisi</small>
                                    <strong>{{ $order->technician->name }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="order-row-actions" style="flex-direction:column;align-items:stretch;margin-top:0;min-width:240px">
                        <a class="btn dark" target="_blank" href="{{ route('admin.orders.estimate-whatsapp', $order) }}">Kirim Estimasi WhatsApp</a>
                        <form method="post" action="{{ route('admin.orders.approve', $order) }}">
                            @csrf
                            <button class="btn primary" style="width:100%">Customer Setuju (Lanjut)</button>
                        </form>
                        <form method="post" action="{{ route('admin.orders.cancel', $order) }}">
                            @csrf
                            <button class="btn danger" style="width:100%">Cancel (Kembalikan)</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
