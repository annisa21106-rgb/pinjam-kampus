@extends('layouts.app', ['title' => 'Bukti Form ' . $borrowing->code])

@section('content')
<style>
    @media print {
        .no-print,
        aside,
        nav,
        .sidebar,
        .navbar,
        .breadcrumb {
            display: none !important;
        }
        main,
        .content-wrapper,
        .container,
        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .receipt-card {
            border: 1px solid #CBD5E1 !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4 no-print">
    <div>
        <div class="text-uppercase small fw-semibold" style="color:#1E3A8A;letter-spacing:.05em;">PORTAL PEMINJAMAN</div>
        <h1 class="h3 fw-bold mb-1">Bukti Form Peminjaman</h1>
        <p class="text-secondary small mb-0">Kode: {{ $borrowing->code }}</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('peminjaman.index') }}"
           class="btn px-3 py-2 fw-semibold"
           style="border:1px solid #CBD5E1; color:#1E3A8A; background:#fff; border-radius:10px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn px-3 py-2 fw-semibold"
                style="border:1px solid #CBD5E1; color:#1E3A8A; background:#fff; border-radius:10px;">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>

        @if (in_array($borrowing->status, ['Disetujui', 'Diambil', 'Menunggu Verifikasi Kembali', 'Dikembalikan'], true))
            <a href="{{ route('peminjaman.pdf', $borrowing) }}"
               class="btn px-3 py-2 fw-semibold text-white"
               style="background:#1E3A8A; border-color:#1E3A8A; border-radius:10px;">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF
            </a>
        @endif
    </div>
</div>

<div class="bg-white border rounded-4 p-4 receipt-card">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div class="h5 fw-bold mb-0" style="color:#1E3A8A;">PinjamKampus</div>
        <span class="badge rounded-pill px-3 py-2" style="background:#EFF6FF;color:#1E3A8A;">
            {{ $borrowing->status }}
        </span>
    </div>

    <div class="row g-3 small mb-4">
        <div class="col-md-6"><strong>Kode:</strong> {{ $borrowing->code }}</div>
        <div class="col-md-6"><strong>Status:</strong> {{ $borrowing->status }}</div>
        <div class="col-md-6"><strong>Peminjam:</strong> {{ $borrowing->user->name ?? '-' }}</div>
        <div class="col-md-6"><strong>Email:</strong> {{ $borrowing->user->email ?? '-' }}</div>
        <div class="col-md-6"><strong>Item:</strong> {{ $borrowing->item->name ?? '-' }}</div>
        <div class="col-md-6"><strong>Kategori:</strong> {{ $borrowing->item->category ?? '-' }}</div>
        <div class="col-md-6"><strong>Tanggal Pinjam:</strong> {{ optional($borrowing->start_date)->format('d/m/Y') }}</div>
        <div class="col-md-6"><strong>Tanggal Selesai:</strong> {{ optional($borrowing->end_date)->format('d/m/Y') }}</div>
        <div class="col-md-6"><strong>Lokasi Ambil:</strong> {{ $borrowing->pickup_location ?? '-' }}</div>
        <div class="col-md-6">
            <strong>Jam Ambil:</strong>
            {{ $borrowing->pickup_time ? \Illuminate\Support\Str::of($borrowing->pickup_time)->substr(0, 5) . ' WIB' : '-' }}
        </div>
        <div class="col-12">
            <strong>Tujuan:</strong>
            <div class="mt-1">{{ $borrowing->purpose }}</div>
        </div>
    </div>

    <div>
        <div class="small fw-semibold mb-2">Foto Kondisi Awal:</div>
        @if ($borrowing->photo_before)
            <img src="{{ asset('storage/' . $borrowing->photo_before) }}"
                 alt="Foto kondisi awal"
                 class="rounded border"
                 style="max-width:420px; max-height:280px; object-fit:contain; background:#F8FAFC;">
        @else
            <div class="p-3 border rounded bg-light text-secondary small">
                Belum ada foto kondisi awal yang diunggah.
            </div>
        @endif
    </div>
</div>
@endsection
