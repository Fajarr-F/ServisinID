<article class="tech-card {{ $mine ? 'is-mine' : '' }}">
    <div class="tech-card-head">
        <span class="order-code">{{ $order->order_code }}</span>
        <span class="status-pill is-{{ $order->status }}">{{ str_replace('_', ' ', $order->status) }}</span>
    </div>

    <h3>{{ $order->customer_name }}</h3>
    <div class="tech-card-service">{{ $order->service->name }}</div>

    <div class="tech-card-info">
        <div><strong>Keluhan:</strong> {{ $order->complaint ?: '-' }}</div>
        <div><strong>Alamat:</strong> {{ $order->address }}</div>
    </div>

    @if($order->latitude && $order->longitude)
        <div id="map-order-{{ $order->id }}" class="mini-map" data-order-map data-lat="{{ $order->latitude }}" data-lng="{{ $order->longitude }}"></div>
        <a class="text-link" style="font-size:13px" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&query={{ $order->latitude }},{{ $order->longitude }}">Buka rute di Google Maps →</a>
    @else
        <p class="muted" style="font-size:13px;margin-top:10px">Koordinat pelanggan belum tersedia.</p>
    @endif

    <div class="tech-card-actions">
        @if(!$mine)
            <form method="post" action="{{ route('teknisi.orders.take', $order) }}">
                @csrf
                <button class="btn primary" style="width:100%">Ambil Orderan</button>
            </form>
        @elseif($order->status === 'on_progress')
            <details class="tech-drawer">
                <summary>Selesai di Tempat</summary>
                <form method="post" action="{{ route('teknisi.orders.complete-onsite', $order) }}">
                    @csrf
                    <label class="field">Laporan kerusakan / sparepart
                        <textarea name="damage_report" required></textarea>
                    </label>
                    <label class="field">Biaya akhir (Rp)
                        <input type="number" name="final_price" required>
                    </label>
                    <button class="btn primary">Selesaikan &amp; Hitung Komisi</button>
                </form>
            </details>

            <details class="tech-drawer">
                <summary>Dibawa ke Workshop</summary>
                <form method="post" action="{{ route('teknisi.orders.workshop', $order) }}">
                    @csrf
                    <label class="field">Laporan kerusakan / sparepart
                        <textarea name="damage_report" required></textarea>
                    </label>
                    <label class="field">Estimasi pengerjaan
                        <input name="estimated_duration" placeholder="Contoh: 2–3 hari kerja" required>
                    </label>
                    <label class="field">Estimasi biaya asli (Rp)
                        <input type="number" name="workshop_estimate_price" required>
                    </label>
                    <button class="btn dark">Kirim ke Pengecekan Admin</button>
                </form>
            </details>
        @elseif($order->status === 'repairing')
            <form method="post" action="{{ route('teknisi.orders.complete-workshop', $order) }}" style="display:grid;gap:10px;padding-top:6px;border-top:1px solid var(--rule)">
                @csrf
                <label class="field">Konfirmasi biaya final (Rp)
                    <input type="number" name="final_price" required>
                </label>
                <button class="btn primary">Selesaikan Perbaikan Workshop</button>
            </form>
        @endif
    </div>
</article>
