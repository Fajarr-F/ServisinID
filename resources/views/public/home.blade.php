@extends('layouts.app')
@section('title', 'ServisinID — Solusi Elektronik Terpercaya')
@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow">Layanan Elektronik Panggilan</span>
            <h1 class="hero-title">Perbaikan cepat, <em>hasil rapi &amp; jelas.</em></h1>
            <p class="hero-lead">Maintenance, diagnosa, dan instalasi perangkat elektronik rumah maupun kantor langsung ke lokasi Anda di area Bangil dan sekitarnya.</p>
            <div class="hero-actions">
                <a class="btn primary" href="#pesan">Pesan Servis</a>
                <a class="text-link" href="#layanan">Lihat daftar layanan</a>
            </div>
            <div class="hero-footnote">
                <div class="hero-meta-item">
                    <small>Area Utama</small>
                    <strong>Bangil &amp; Radius 5 km</strong>
                </div>
                <div class="hero-meta-item">
                    <small>Konfirmasi Biaya</small>
                    <strong>Estimasi sebelum kerja</strong>
                </div>
                <div class="hero-meta-item">
                    <small>Skema Layanan</small>
                    <strong>Di tempat / Workshop</strong>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-map-frame">
                <div id="hero-map" class="hero-map"></div>
            </div>
            <div class="hero-map-badge">
                <div class="badge-kicker"><span class="pulse-dot"></span> Peta Jangkauan</div>
                <strong>Workshop ServisinID</strong>
                <span>Klik wilayah desa untuk melihat riwayat layanan.</span>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="services-section">
    <div class="container services-layout">
        <div class="services-intro">
            <span class="eyebrow">Katalog Layanan</span>
            <h2>Tarif awal yang transparan</h2>
            <p>Pilih kategori untuk menyaring daftar. Biaya final selalu dikonfirmasi ulang setelah pengecekan perangkat.</p>
            <div class="filter-pills" role="tablist" aria-label="Filter kategori layanan">
                <button type="button" class="pill-btn is-active" data-filter-category="all">Semua</button>
                <button type="button" class="pill-btn" data-filter-category="maintenance">Maintenance</button>
                <button type="button" class="pill-btn" data-filter-category="instalasi">Instalasi</button>
            </div>
        </div>

        <div class="service-list">
            @foreach($services as $service)
                <article class="service-row" data-service-category="{{ strtolower($service->category) }}">
                    <span class="service-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="service-body">
                        <div class="service-head">
                            <h3>{{ $service->name }}</h3>
                            <span class="tag {{ strtolower($service->category) }}">{{ ucfirst($service->category) }}</span>
                        </div>
                        <p>{{ $service->description }}</p>
                    </div>
                    <div class="service-price">
                        <small>Mulai dari</small>
                        <strong>Rp {{ number_format($service->estimated_price, 0, ',', '.') }}</strong>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="principles-section">
    <div class="container">
        <div class="principles-top">
            <span class="eyebrow light">Kenapa ServisinID</span>
            <h2>Dirancang supaya Anda tidak perlu menebak biaya atau jadwal teknisi.</h2>
        </div>

        <div class="principles-offset">
            <div class="principle-item">
                <span class="principle-num">01</span>
                <h3>Respons cepat</h3>
                <p>Order masuk diteruskan admin ke teknisi yang tersedia lengkap dengan titik lokasi pelanggan.</p>
            </div>
            <div class="principle-item">
                <span class="principle-num">02</span>
                <h3>Estimasi terbuka</h3>
                <p>Untuk perangkat yang dibawa ke workshop, laporan kerusakan dan estimasi dikirim via WhatsApp sebelum dikerjakan.</p>
            </div>
            <div class="principle-item">
                <span class="principle-num">03</span>
                <h3>Garansi kerja</h3>
                <p>Teknisi terverifikasi dengan catatan riwayat perbaikan yang rapi agar setiap pekerjaan bisa dipertanggungjawabkan.</p>
            </div>
        </div>
    </div>
</section>

<section id="pesan" class="order-section">
    <div class="container order-layout">
        <aside class="order-aside">
            <span class="eyebrow">Formulir Order</span>
            <h2>Pesan teknisi ke lokasi Anda</h2>
            <p>Lengkapi detail perangkat dan tandai titik peta supaya teknisi dapat menjangkau alamat dengan tepat.</p>

            <ol class="step-list">
                <li>
                    <span class="step-num">1</span>
                    <div>
                        <strong>Isi detail &amp; keluhan</strong>
                        <span>Pilih jenis layanan untuk melihat estimasi awal.</span>
                    </div>
                </li>
                <li>
                    <span class="step-num">2</span>
                    <div>
                        <strong>Tandai titik di peta</strong>
                        <span>Gunakan lokasi otomatis atau geser pin ke lokasi Anda.</span>
                    </div>
                </li>
                <li>
                    <span class="step-num">3</span>
                    <div>
                        <strong>Konfirmasi via WhatsApp</strong>
                        <span>Admin meneruskan order ke teknisi dan mengirim pembaruan.</span>
                    </div>
                </li>
            </ol>
        </aside>

        <form class="order-card-form" method="post" action="{{ route('orders.store') }}">
            @csrf

            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            <div class="form-row">
                <label class="field">Nama pelanggan
                    <input name="customer_name" placeholder="Nama lengkap Anda" required>
                </label>
                <label class="field">No. WhatsApp
                    <input name="customer_phone" placeholder="08..." required>
                </label>
            </div>

            <label class="field">Alamat lengkap
                <textarea name="address" placeholder="Nama jalan, nomor rumah, patokan terdekat" required></textarea>
            </label>

            <label class="field">Jenis layanan
                <select name="service_id" id="service-select" required>
                    <option value="">Pilih layanan</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" data-price="{{ $service->estimated_price }}">{{ $service->name }} (Rp {{ number_format($service->estimated_price, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </label>

            <div id="estimate" class="estimate-bar">
                <span>Estimasi awal</span>
                <strong id="estimate-value">Rp 0</strong>
            </div>

            <label class="field">Keluhan / kerusakan
                <textarea name="complaint" placeholder="Ceritakan kendala perangkat Anda (opsional)"></textarea>
            </label>

            <div>
                <div class="map-toolbar">
                    <span>Titik lokasi pelanggan</span>
                    <button type="button" class="btn small soft" id="use-location">Gunakan Lokasi Saya</button>
                </div>
                <div id="order-map" class="map"></div>
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
            </div>

            <div class="form-submit-row">
                <span class="form-submit-note">Tidak ada pembayaran di muka saat kirim order.</span>
                <button class="btn primary">Kirim Order</button>
            </div>
        </form>
    </div>
</section>

<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <a class="brand" href="{{ route('home') }}"><span class="brand-dot" aria-hidden="true"></span>Servisin<span>ID</span></a>
            <p style="margin-top:6px">Layanan perbaikan &amp; instalasi elektronik — Bangil, Pasuruan.</p>
        </div>
        <div class="footer-links">
            <a href="#layanan">Layanan</a>
            <a href="#pesan">Pesan Servis</a>
            <a href="/login">Portal Tim</a>
        </div>
    </div>
</footer>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>
<script>
window.servisinOrderLocations = @json($orderLocations);
</script>
<script>
document.addEventListener('DOMContentLoaded', () => initPublicMaps());
</script>
@endsection
