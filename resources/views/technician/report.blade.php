@extends('layouts.app')
@section('title', 'Laporan Gaji — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Pendapatan</span>
            <h1>Laporan &amp; Gaji Pribadi</h1>
            <p>Ringkasan pekerjaan selesai dan komisi 70% berdasarkan periode yang dipilih.</p>
        </div>
        <a class="btn dark small" href="{{ route('teknisi.salary-slip', ['month' => $month, 'year' => $year]) }}">Lihat / Cetak Slip Gaji</a>
    </div>

    <form class="filter-bar" method="get">
        <label>Bulan
            <input type="number" name="month" min="1" max="12" value="{{ $month }}">
        </label>
        <label>Tahun
            <input type="number" name="year" value="{{ $year }}">
        </label>
        <button class="btn primary small" style="height:40px">Terapkan</button>
    </form>

    <div class="summary-strip">
        <div class="summary-box highlight">
            <span>Total Gaji / Komisi (70%)</span>
            <b>Rp {{ number_format($orders->sum('technician_fee'), 0, ',', '.') }}</b>
        </div>
        <div class="summary-box">
            <span>Total Nilai Servis</span>
            <b>Rp {{ number_format($orders->sum('final_price'), 0, ',', '.') }}</b>
        </div>
        <div class="summary-box">
            <span>Job Selesai</span>
            <b>{{ $orders->count() }}</b>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Layanan</th>
                    <th>Selesai</th>
                    <th class="num">Nilai Servis</th>
                    <th class="num">Gaji (70%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="mono" style="font-size:12.5px">{{ $order->order_code }}</td>
                        <td><strong>{{ $order->service->name }}</strong></td>
                        <td class="muted">{{ $order->completed_at->format('d/m/Y') }}</td>
                        <td class="num">Rp {{ number_format($order->final_price, 0, ',', '.') }}</td>
                        <td class="num"><strong>Rp {{ number_format($order->technician_fee, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted" style="text-align:center;padding:32px">Belum ada pekerjaan selesai pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
