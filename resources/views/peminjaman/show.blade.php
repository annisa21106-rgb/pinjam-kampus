@extends('layouts.app', ['title' => 'Detail & Pengembalian'])

@section('content')
@php
    $isAdmin = auth()->user()?->role === 'admin';
    $pickupTimeFormatted = $borrowing->pickup_time
        ? \Illuminate\Support\Str::of($borrowing->pickup_time)->substr(0, 5) . ' WIB'
        : '-';

    $badgeStyle = match ($borrowing->status) {
        'Disetujui'                    => 'bg-success text-white',
        'Diambil'                      => 'bg-info text-dark',
        'Menunggu Verifikasi Kembali' => 'bg-warning text-dark',
        'Dikembalikan'                 => 'bg-primary text-white',
        'Ditolak'                      => 'bg-danger text-white',
        default                        => 'bg-warning text-dark',
    };

    $currentCondition = old('condition_status', $borrowing->item->condition_status ?? 'Baik');
@endphp

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="text-uppercase small fw-semibold" style="color:#1E3A8A;letter-spacing:.05em;">PORTAL PEMINJAMAN</div>
        <h1 class="h3 fw-bold mb-1">Detail &amp; Pengembalian</h1>
        <p class="text-secondary small mb-0">Lihat rincian pinjaman, jadwal pengambilan, dan dokumentasikan kondisi barang.</p>
    </div>
    <a href="{{ $isAdmin ? route('admin.verifikasi.index') : route('peminjaman.index') }}"
       class="btn px-3 py-2 fw-semibold"
       style="border:1px solid #CBD5E1; color:#1E3A8A; background:#fff; border-radius:10px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

{{-- Flash message --}}
@if (session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Ringkasan & Status Jadwal Ambil --}}
<div class="bg-white border rounded-4 p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="small text-secondary">{{ $borrowing->code ?? ('PK-' . str_pad($borrowing->id, 4, '0', STR_PAD_LEFT)) }}</div>
            <h2 class="h5 fw-bold mb-1">{{ $borrowing->item->name ?? 'Item' }}</h2>
            <div class="small text-secondary">
                Peminjam: <strong>{{ $borrowing->user->name ?? '-' }}</strong> ·
                {{ optional($borrowing->start_date)->format('d M Y') }} – {{ optional($borrowing->end_date)->format('d M Y') }}
            </div>
        </div>
        <span class="badge rounded-pill px-3 py-2 {{ $badgeStyle }}">{{ $borrowing->status }}</span>
    </div>

    <hr>

    @if ($borrowing->status === 'Menunggu')
        <div class="alert alert-warning border-0 mb-0">
            Menunggu <strong>ACC admin</strong>. Lokasi dan jam pengambilan akan muncul setelah pengajuan disetujui.
        </div>
    @elseif ($borrowing->status === 'Ditolak')
        <div class="alert alert-danger border-0 mb-0">
            Pengajuan ditolak.
            @if ($borrowing->rejection_reason)
                Alasan: <strong>{{ $borrowing->rejection_reason }}</strong>
            @endif
        </div>
    @elseif ($borrowing->status === 'Disetujui')
        <div class="alert alert-success border-0 mb-0">
            <div class="fw-bold mb-1">Pengajuan Disetujui — Barang Sudah Boleh Diambil</div>
            <div class="row g-2 small">
                <div class="col-md-6">Tempat Pengambilan: <strong>{{ $borrowing->pickup_location ?? '-' }}</strong></div>
                <div class="col-md-6">Jam Pengambilan: <strong>{{ $pickupTimeFormatted }}</strong></div>
            </div>
            <div class="small mt-2">
                Setelah tiba di lokasi, silakan unggah <strong>foto kondisi awal</strong> di bawah sebelum barang dipakai.
            </div>
        </div>
    @else
        <div class="row g-3">
            <div class="col-md-6">
                <div class="small text-secondary">Tempat Pengambilan</div>
                <div class="fw-semibold">{{ $borrowing->pickup_location ?? '-' }}</div>
            </div>
            <div class="col-md-6">
                <div class="small text-secondary">Jam Pengambilan</div>
                <div class="fw-semibold">{{ $pickupTimeFormatted }}</div>
            </div>
        </div>
    @endif
</div>

{{-- Dokumentasi Kondisi Barang --}}
<div class="bg-white border rounded-4 p-4 mb-3">
    <h5 class="fw-bold mb-3">Dokumentasi kondisi barang</h5>

    <div class="row g-3">
        {{-- Foto Kondisi Awal (Diunggah User Saat Tiba di Lokasi) --}}
        <div class="col-md-6">
            <div class="small fw-semibold mb-2">Foto kondisi awal (sebelum dipakai)</div>

            @if (!$isAdmin && $borrowing->status === 'Disetujui')
                <form method="POST" action="{{ route('peminjaman.pickup', $borrowing) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo_before" accept="image/*" class="form-control mb-2" required>
                    <button type="submit"
                            class="btn btn-success fw-semibold"
                            style="background:#10B981; border-color:#10B981; border-radius:10px;">
                        Unggah Foto Awal &amp; Mulai Pakai
                    </button>
                </form>
            @elseif ($borrowing->photo_before)
                <img src="{{ asset('storage/' . $borrowing->photo_before) }}"
                     alt="Foto kondisi awal"
                     class="img-fluid rounded border"
                     style="max-height:260px; object-fit:contain;">
            @else
                <div class="p-4 border rounded bg-light text-secondary small">
                    Belum diunggah. Unggah setelah pengajuan disetujui admin.
                </div>
            @endif
        </div>

        {{-- Foto Kondisi Kembali (Diunggah User Setelah Dipakai) --}}
        <div class="col-md-6">
            <div class="small fw-semibold mb-2">Foto kondisi kembali (sesudah dipakai)</div>

            @if (!$isAdmin && $borrowing->status === 'Diambil')
                <form method="POST" action="{{ route('peminjaman.return', $borrowing) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo_after" accept="image/*" class="form-control mb-2" required>
                    <textarea name="return_notes" rows="2" class="form-control mb-2"
                              placeholder="Catatan kondisi setelah dipakai (opsional)">{{ old('return_notes', $borrowing->return_notes) }}</textarea>
                    <button type="submit"
                            class="btn fw-semibold text-white"
                            style="background:#1E3A8A; border-color:#1E3A8A; border-radius:10px;">
                        Konfirmasi Kembali
                    </button>
                </form>
            @elseif ($borrowing->photo_after)
                <img src="{{ asset('storage/' . $borrowing->photo_after) }}"
                     alt="Foto kondisi kembali"
                     class="img-fluid rounded border"
                     style="max-height:260px; object-fit:contain;">
                @if ($borrowing->return_notes)
                    <div class="small text-secondary mt-2">Catatan: {{ $borrowing->return_notes }}</div>
                @endif
            @else
                <div class="p-4 border rounded bg-light text-secondary small">
                    Tersedia setelah foto kondisi awal diunggah.
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Panel Verifikasi Pengembalian Khusus Admin --}}
@if ($isAdmin && in_array($borrowing->status, ['Diambil', 'Menunggu Verifikasi Kembali'], true))
    <div class="bg-white border rounded-4 p-4">
        <h5 class="fw-bold mb-3">Verifikasi Pengembalian Admin</h5>
        <form method="POST" action="{{ route('admin.peminjaman.return', $borrowing) }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Kondisi Item</label>
                <select name="condition_status" class="form-select" required>
                    <option value="Sangat Baik" @selected($currentCondition === 'Sangat Baik')>Sangat Baik (Tersedia)</option>
                    <option value="Baik" @selected($currentCondition === 'Baik')>Baik (Tersedia)</option>
                    <option value="Kurang Baik" @selected($currentCondition === 'Kurang Baik')>Kurang Baik (Tidak Tersedia)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Foto Kondisi Kembali (Opsional jika sudah ada)</label>
                <input type="file" name="photo_after" accept="image/*" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Catatan Admin</label>
                <input type="text" name="return_notes" class="form-control"
                       value="{{ old('return_notes', $borrowing->return_notes) }}"
                       placeholder="Catatan verifikasi...">
            </div>
            <div class="col-12">
                <button type="submit"
                        class="btn fw-semibold text-white"
                        style="background:#1E3A8A; border-color:#1E3A8A; border-radius:10px;">
                    Konfirmasi Selesai Dikembalikan
                </button>
            </div>
        </form>
    </div>
@endif
@endsection
