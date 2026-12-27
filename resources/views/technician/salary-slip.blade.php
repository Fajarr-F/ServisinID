<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Slip Gaji — {{ auth()->user()->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:'Inter',-apple-system,sans-serif;color:#14211d;background:#faf9f6;padding:24px}
        .toolbar{max-width:740px;margin:0 auto 18px;display:flex;justify-content:space-between;align-items:center;gap:12px}
        .back-link{color:#66726d;text-decoration:none;font-size:13.5px;font-weight:500}
        .back-link:hover{color:#14211d}
        .print-btn{border:0;background:#14211d;color:#fff;padding:10px 18px;border-radius:999px;font:inherit;font-size:13.5px;font-weight:600;cursor:pointer}
        .print-btn:hover{background:#0d6e52}
        .slip{max-width:740px;margin:0 auto;background:#fff;border:1px solid rgba(20,33,29,.12);border-radius:18px;padding:44px 48px}
        .slip-head{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;padding-bottom:28px;border-bottom:1px solid rgba(20,33,29,.12)}
        .brand{display:inline-flex;align-items:center;gap:8px;font-family:'Plus Jakarta Sans',sans-serif;font-size:22px;font-weight:800;letter-spacing:-.04em}
        .brand-dot{width:8px;height:8px;border-radius:50%;background:#0d6e52}
        .brand span{color:#0d6e52}
        .period{text-align:right}
        .period small{display:block;font-family:'JetBrains Mono',monospace;font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#66726d}
        .period h1{margin:6px 0 2px;font-family:'Plus Jakarta Sans',sans-serif;font-size:26px;letter-spacing:-.03em}
        .period p{margin:0;color:#66726d;font-size:14px}
        .meta{display:grid;grid-template-columns:1.3fr 1fr 0.7fr;gap:24px;padding:28px 0;border-bottom:1px solid rgba(20,33,29,.12)}
        .meta small{display:block;font-family:'JetBrains Mono',monospace;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#66726d;margin-bottom:5px}
        .meta strong{font-size:15px}
        .items{width:100%;border-collapse:collapse;margin-top:24px;font-size:13.5px}
        .items th{text-align:left;padding:10px 0;border-bottom:1px solid rgba(20,33,29,.12);font-family:'JetBrains Mono',monospace;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:#66726d;font-weight:500}
        .items td{padding:12px 0;border-bottom:1px solid rgba(20,33,29,.07)}
        .items .num{text-align:right;font-variant-numeric:tabular-nums}
        .total-band{margin-top:28px;background:#e6f2ee;border-radius:14px;padding:22px 26px;display:flex;justify-content:space-between;align-items:baseline;gap:16px;flex-wrap:wrap}
        .total-band span{font-size:13.5px;font-weight:600;color:#0d6e52}
        .total-band strong{font-family:'Plus Jakarta Sans',sans-serif;font-size:30px;font-weight:800;letter-spacing:-.03em;color:#0d6e52;font-variant-numeric:tabular-nums}
        @media(max-width:600px){body{padding:14px}.slip{padding:26px 22px}.slip-head{flex-direction:column}.period{text-align:left}.meta{grid-template-columns:1fr}}
        @media print{body{background:#fff;padding:0}.toolbar{display:none!important}.slip{border:0;border-radius:0;max-width:none;padding:24px}}
    </style>
</head>
<body>
    <div class="toolbar">
        <a class="back-link" href="{{ route('teknisi.report', ['month' => $month, 'year' => $year]) }}">← Kembali ke laporan</a>
        <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <main class="slip">
        <header class="slip-head">
            <div>
                <div class="brand"><span class="brand-dot"></span>Servisin<span>ID</span></div>
                <p style="margin:6px 0 0;font-size:13px;color:#66726d">Layanan Elektronik — Bangil, Pasuruan</p>
            </div>
            <div class="period">
                <small>Slip Gaji Teknisi</small>
                <h1>{{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}</h1>
                <p>Skema komisi 70% dari nilai servis</p>
            </div>
        </header>

        <section class="meta">
            <div>
                <small>Nama Teknisi</small>
                <strong>{{ auth()->user()->name }}</strong>
            </div>
            <div>
                <small>No. HP</small>
                <strong>{{ auth()->user()->phone ?: '-' }}</strong>
            </div>
            <div>
                <small>Job Selesai</small>
                <strong>{{ $orders->count() }}</strong>
            </div>
        </section>

        @if($orders->isNotEmpty())
            <table class="items">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Layanan</th>
                        <th class="num">Komisi 70%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td style="font-family:'JetBrains Mono',monospace;font-size:12px">{{ $order->order_code }}</td>
                            <td>{{ $order->service->name }}</td>
                            <td class="num">Rp {{ number_format($order->technician_fee, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="total-band">
            <span>Total Gaji Bulan Ini (70%)</span>
            <strong>Rp {{ number_format($orders->sum('technician_fee'), 0, ',', '.') }}</strong>
        </div>
    </main>
</body>
</html>
