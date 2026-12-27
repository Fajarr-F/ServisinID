@extends('layouts.app')
@section('title', 'Masuk — ServisinID')
@section('content')
<section class="auth-split">
    <div class="auth-brand-panel">
        <div>
            <span class="eyebrow light">Portal Internal</span>
            <h2>Kelola order, workshop, dan komisi dalam satu ruang tenang.</h2>
            <p>Akses khusus untuk admin dan teknisi ServisinID dalam memantau pesanan masuk, pengecekan perangkat, serta laporan bulanan.</p>
        </div>
        <div class="auth-brand-meta">ServisinID · Bangil, Pasuruan</div>
    </div>

    <div class="auth-form-panel">
        <div class="auth-box">
            <div>
                <h1>Masuk ke akun</h1>
                <p class="auth-sub">Gunakan email dan password yang terdaftar.</p>
            </div>

            @if($errors->any())
                <div class="alert error">{{ $errors->first() }}</div>
            @endif

            <form method="post" action="/login">
                @csrf
                <label class="field">Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@servisin.id" required>
                </label>
                <label class="field">Password
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </label>
                <button class="btn primary" style="margin-top:6px">Masuk</button>
            </form>

            <a href="{{ route('home') }}" class="text-link" style="justify-self:start">← Kembali ke beranda</a>
        </div>
    </div>
</section>
@endsection
