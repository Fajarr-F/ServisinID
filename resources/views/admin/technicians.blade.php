@extends('layouts.app')
@section('title', 'Manajemen Teknisi — ServisinID')
@section('content')
<section class="panel">
    <div class="panel-header">
        <div>
            <span class="eyebrow">Tim Lapangan</span>
            <h1>Manajemen Teknisi</h1>
            <p>Kelola akun teknisi yang dapat mengambil dan menyelesaikan order servis.</p>
        </div>
        <span class="section-count">{{ $technicians->count() }} teknisi</span>
    </div>

    @if(session('success'))
        <div class="alert success" style="margin-bottom:20px">{{ session('success') }}</div>
    @endif

    <div class="split-workspace">
        <form class="sticky-form" method="post" action="{{ route('admin.technicians.store') }}">
            @csrf
            <h2>Tambah Teknisi</h2>
            <label class="field">Nama lengkap
                <input name="name" placeholder="Nama teknisi" required>
            </label>
            <label class="field">Email
                <input type="email" name="email" placeholder="teknisi@servisin.id" required>
            </label>
            <label class="field">No. HP / WhatsApp
                <input name="phone" placeholder="08...">
            </label>
            <label class="field">Password
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
            </label>
            <button class="btn primary">Tambah Teknisi</button>
        </form>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th class="num">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($technicians as $technician)
                        <tr>
                            <td><strong>{{ $technician->name }}</strong></td>
                            <td class="muted">{{ $technician->email }}</td>
                            <td class="mono" style="font-size:13px">{{ $technician->phone ?: '-' }}</td>
                            <td class="num">
                                <form method="post" action="{{ route('admin.technicians.destroy', $technician) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger small">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted" style="text-align:center;padding:30px">Belum ada teknisi terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
