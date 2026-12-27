@extends('layouts.app')
@section('title', 'Manajemen Layanan — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Katalog</span>
            <h1>Manajemen Layanan</h1>
            <p>Tambahkan jenis layanan baru beserta estimasi tarif awal untuk pelanggan.</p>
        </div>
        <span class="section-count">{{ $services->count() }} layanan</span>
    </div>

    @if(session('success'))
        <div class="alert success" style="margin-bottom:20px">{{ session('success') }}</div>
    @endif

    <div class="split-workspace">
        <form class="sticky-form" method="post" action="{{ route('admin.services.store') }}">
            @csrf
            <h2>Tambah Layanan Baru</h2>
            <label class="field">Nama layanan
                <input name="name" placeholder="Contoh: Service AC Split" required>
            </label>
            <label class="field">Kategori
                <select name="category">
                    <option value="maintenance">Maintenance</option>
                    <option value="instalasi">Instalasi</option>
                </select>
            </label>
            <label class="field">Tarif estimasi awal (Rp)
                <input type="number" name="estimated_price" placeholder="150000" required>
            </label>
            <label class="field">Deskripsi
                <textarea name="description" placeholder="Ringkasan cakupan pengerjaan"></textarea>
            </label>
            <button class="btn primary">Tambah Layanan</button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Kategori</th>
                        <th class="num">Estimasi</th>
                        <th class="num">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>
                                <strong>{{ $service->name }}</strong>
                                @if($service->description)
                                    <div class="muted" style="font-size:13px;margin-top:2px">{{ $service->description }}</div>
                                @endif
                            </td>
                            <td><span class="tag {{ strtolower($service->category) }}">{{ ucfirst($service->category) }}</span></td>
                            <td class="num"><strong>Rp {{ number_format($service->estimated_price, 0, ',', '.') }}</strong></td>
                            <td class="num">
                                <form method="post" action="{{ route('admin.services.destroy', $service) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger small">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted" style="text-align:center;padding:30px">Belum ada layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
