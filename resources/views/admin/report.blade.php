@extends('layouts.app')
@section('title', 'Laporan & Rekap Gaji — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Keuangan</span>
            <h1>Laporan &amp; Rekap Gaji</h1>
            <p>Ringkasan transaksi selesai, pembagian komisi teknisi (70%), dan bagian usaha (30%).</p>
        </div>
    </div>

    <form class="filter-bar" method="get">
        <label>Bulan
            <input type="number" name="month" min="1" max="12" value="{{ $month }}">
        </label>
        <label>Tahun
            <input type="number" name="year" value="{{ $year }}">
        </label>
        <label style="min-width:180px">Teknisi
            <select name="technician">
                <option value="">Semua teknisi</option>
                @foreach($technicians as $t)
                    <option value="{{ $t->id }}" @selected($technicianId == $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn dark small" style="height:40px">Terapkan Filter</button>
    </form>

    <div class="summary-strip four">
        <div class="summary-box highlight">
            <span>Total Nilai Servis</span>
            <b>Rp {{ number_format($orders->sum('final_price'), 0, ',', '.') }}</b>
        </div>
        <div class="summary-box">
            <span>Gaji Teknisi (70%)</span>
            <b>Rp {{ number_format($orders->sum('technician_fee'), 0, ',', '.') }}</b>
        </div>
        <div class="summary-box">
            <span>Bagian Usaha (30%)</span>
            <b>Rp {{ number_format($orders->sum('company_fee'), 0, ',', '.') }}</b>
        </div>
        <div class="summary-box">
            <span>Order Selesai</span>
            <b>{{ $orders->count() }}</b>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Teknisi</th>
                    <th class="num">Nilai Servis</th>
                    <th class="num">Gaji 70%</th>
                    <th class="num">Usaha 30%</th>
                    <th class="num">Nota</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="mono" style="font-size:12.5px">{{ $order->order_code }}</td>
                        <td><strong>{{ $order->customer_name }}</strong></td>
                        <td class="muted">{{ $order->technician?->name ?? '-' }}</td>
                        <td class="num"><strong>Rp {{ number_format($order->final_price, 0, ',', '.') }}</strong></td>
                        <td class="num">Rp {{ number_format($order->technician_fee, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format($order->company_fee, 0, ',', '.') }}</td>
                        <td class="num">
                            <a class="btn small soft" target="_blank" href="{{ route('admin.orders.invoice-whatsapp', $order) }}">Kirim WA</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted" style="text-align:center;padding:32px">Tidak ada order selesai pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
