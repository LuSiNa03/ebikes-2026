<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk Rental #{{ $rental->id }}</title>
    <style>
        @page { size: 58mm 80mm; margin: 3mm; }
        * { box-sizing: border-box; }
        body { width: 52mm; margin: 0 auto; font-family: Arial, sans-serif; color: #111; font-size: 10px; }
        .center { text-align: center; }
        .bold { font-weight: 700; }
        .line { border-top: 1px dashed #111; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; gap: 6px; margin: 2px 0; }
        .row span:last-child { text-align: right; }
        .small { font-size: 9px; }
        .print { margin-top: 8px; width: 100%; padding: 6px; border: 1px solid #111; background: #fff; }
        @media print { .print { display: none; } body { width: 52mm; } }
    </style>
</head>
<body>
    <div class="center bold">STRUK E-RENTBIKE</div>
    <div class="center small">{{ $rental->bike->owner->name ?? 'Pemilik Rental' }}</div>
    <div class="center small">{{ $rental->bike->owner->address ?? 'Alamat usaha belum diisi' }}</div>
    <div class="line"></div>

    <div class="row"><span>No Struk</span><span>#{{ str_pad($rental->id, 6, '0', STR_PAD_LEFT) }}</span></div>
    <div class="row"><span>Tanggal</span><span>{{ $rental->created_at->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span>Penyewa</span><span>{{ $rental->user->name }}</span></div>
    <div class="row"><span>Kode</span><span>{{ $rental->user->user_code ?? '-' }}</span></div>
    <div class="line"></div>

    <div class="row"><span>Sepeda</span><span>{{ $rental->bike->name }}</span></div>
    <div class="row"><span>Durasi</span><span>{{ $rental->duration }} menit</span></div>
    <div class="row"><span>Mulai</span><span>{{ $rental->start_time->format('H:i') }}</span></div>
    <div class="row"><span>Selesai</span><span>{{ $rental->end_time->format('H:i') }}</span></div>
    <div class="line"></div>

    <div class="row"><span>Sewa</span><span>Rp{{ number_format($rental->total_price, 0, ',', '.') }}</span></div>
    <div class="row"><span>Fee</span><span>Rp{{ number_format($rental->platform_fee, 0, ',', '.') }}</span></div>
    <div class="row"><span>Denda</span><span>Rp{{ number_format($rental->late_fee + $rental->penalty_price, 0, ',', '.') }}</span></div>
    <div class="line"></div>
    <div class="row bold"><span>Total</span><span>Rp{{ number_format($rental->payment?->amount ?? ($rental->total_price + $rental->platform_fee + $rental->late_fee + $rental->penalty_price), 0, ',', '.') }}</span></div>
    <div class="row"><span>Metode</span><span>{{ $rental->payment?->payment_method ?? '-' }}</span></div>
    <div class="row"><span>Status</span><span>{{ strtoupper($rental->payment?->status ?? $rental->status) }}</span></div>

    <div class="line"></div>
    <div class="center small">Terima kasih.</div>
    <button class="print" onclick="window.print()">Cetak 58mm x 80mm</button>
</body>
</html>
