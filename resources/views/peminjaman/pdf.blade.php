<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Peminjaman - {{ $borrowing->code }}</title>
    <style>
        @page { margin: 24px 28px; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11.5px;
            color: #0F172A;
            margin: 0;
        }
        .header {
            border-bottom: 2px solid #1E3A8A;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 19px;
            font-weight: 700;
            color: #1E3A8A;
            margin: 0 0 2px 0;
        }
        .subtitle {
            font-size: 10.5px;
            color: #64748B;
            margin: 0;
        }
        .card {
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            width: 50%;
            padding: 4px 6px 4px 0;
            vertical-align: top;
        }
        .label {
            font-weight: 700;
            color: #0F172A;
        }
        .photo-title {
            font-weight: 700;
            color: #1E3A8A;
            margin-bottom: 8px;
        }
        .photo-box {
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 8px;
            background: #F8FAFC;
            text-align: center;
        }
        .photo-box img {
            max-width: 100%;
            max-height: 250px;
            height: auto;
        }
        .empty {
            color: #64748B;
            padding: 28px 10px;
            font-size: 10.5px;
        }
    </style>
</head>
<body>
    @php
        $beforePath = $borrowing->photo_before
            ? storage_path('app/public/' . ltrim($borrowing->photo_before, '/'))
            : null;
        $pickupTime = $borrowing->pickup_time
            ? \Illuminate\Support\Str::of($borrowing->pickup_time)->substr(0, 5) . ' WIB'
            : '-';
    @endphp

    <div class="header">
        <div class="brand">PinjamKampus</div>
        <div class="subtitle">Bukti Form Peminjaman — Kode {{ $borrowing->code }}</div>
    </div>

    <div class="card">
        <table class="meta-table">
            <tr>
                <td><span class="label">Kode:</span> {{ $borrowing->code }}</td>
                <td><span class="label">Status:</span> {{ $borrowing->status }}</td>
            </tr>
            <tr>
                <td><span class="label">Peminjam:</span> {{ $borrowing->user->name ?? '-' }}</td>
                <td><span class="label">Email:</span> {{ $borrowing->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <td><span class="label">Item:</span> {{ $borrowing->item->name ?? '-' }}</td>
                <td><span class="label">Kategori:</span> {{ $borrowing->item->category ?? '-' }}</td>
            </tr>
            <tr>
                <td><span class="label">Tanggal Pinjam:</span> {{ optional($borrowing->start_date)->format('d/m/Y') }}</td>
                <td><span class="label">Tanggal Selesai:</span> {{ optional($borrowing->end_date)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td><span class="label">Lokasi Ambil:</span> {{ $borrowing->pickup_location ?? '-' }}</td>
                <td><span class="label">Jam Ambil:</span> {{ $pickupTime }}</td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top:8px;">
                    <span class="label">Tujuan:</span> {{ $borrowing->purpose }}
                </td>
            </tr>
        </table>
    </div>

    <div class="card">
        <div class="photo-title">Foto Kondisi Awal</div>
        <div class="photo-box">
            @if ($beforePath && file_exists($beforePath))
                <img src="file://{{ str_replace('\\', '/', $beforePath) }}" alt="Foto kondisi awal">
            @else
                <div class="empty">Belum ada foto kondisi awal yang diunggah.</div>
            @endif
        </div>
    </div>
</body>
</html>
