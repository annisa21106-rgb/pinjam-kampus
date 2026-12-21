<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Persetujuan {{ $borrowing->code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0F172A; }
        h1 { font-size: 18px; color: #1E3A8A; margin-bottom: 4px; }
        .box { border: 1px solid #CBD5E1; padding: 14px; border-radius: 6px; }
        .row { margin-bottom: 8px; }
    </style>
</head>
<body>
    <h1>PinjamKampus</h1>
    <p>Bukti Persetujuan Peminjaman Alat & Ruangan</p>
    <div class="box">
        <div class="row"><strong>Kode:</strong> {{ $borrowing->code }}</div>
        <div class="row"><strong>Peminjam:</strong> {{ $borrowing->user->name }} ({{ $borrowing->user->email }})</div>
        <div class="row"><strong>Item:</strong> {{ $borrowing->item->name }} ({{ $borrowing->item->category }})</div>
        <div class="row"><strong>Periode:</strong> {{ $borrowing->start_date->format('d/m/Y') }} s/d {{ $borrowing->end_date->format('d/m/Y') }}</div>
        <div class="row"><strong>Tujuan:</strong> {{ $borrowing->purpose }}</div>
        <div class="row"><strong>Status:</strong> {{ $borrowing->status }}</div>
    </div>
</body>
</html>
