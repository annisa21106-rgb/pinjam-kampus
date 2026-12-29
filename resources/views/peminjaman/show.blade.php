@extends('layouts.app', ['title' => "Detail & Pengembalian {$borrowing->code}"])

@section('content')
@php
    $badgeClass = match ($borrowing->status) {
        'Disetujui' => 'pk-badge--approved',
        'Ditolak' => 'pk-badge--rejected',
        'Dikembalikan' => 'pk-badge--returned',
        default => 'pk-badge--waiting',
    };
@endphp

<div class="pk-card p-3 mb-4">
    <div class="row g-2 small">
        <div class="col-md-3"><strong>Kode:</strong> {{ $borrowing->code }}</div>
        <div class="col-md-3"><strong>Peminjam:</strong> {{ $borrowing->user->name }}</div>
        <div class="col-md-3"><strong>Item:</strong> {{ $borrowing->item->name }}</div>
        <div class="col-md-3">
            <strong>Status:</strong>
            <span class="pk-badge {{ $badgeClass }}">{{ $borrowing->status }}</span>
        </div>
        <div class="col-md-6">
            <strong>Periode:</strong> {{ $borrowing->start_date->format('d/m/Y') }} - {{ $borrowing->end_date->format('d/m/Y') }}
        </div>
        <div class="col-md-6"><strong>Tujuan:</strong> {{ $borrowing->purpose }}</div>
        @if ($borrowing->rejection_reason)
            <div class="col-12 text-danger"><strong>Alasan Penolakan:</strong> {{ $borrowing->rejection_reason }}</div>
        @endif
        @if ($borrowing->return_notes)
            <div class="col-12"><strong>Catatan Pengembalian:</strong> {{ $borrowing->return_notes }}</div>
        @endif
    </div>
</div>

<div class="pk-compare-grid">
    <div class="pk-card p-3">
        <div class="small fw-semibold text-secondary mb-2">Foto Kondisi Awal</div>
        @if ($borrowing->photo_before)
            <img src="{{ asset('storage/' . $borrowing->photo_before) }}" alt="Foto awal" class="pk-photo-frame">
        @else
            <div class="pk-photo-empty">Belum ada foto kondisi awal.</div>
        @endif
    </div>
    <div class="pk-card p-3">
        <div class="small fw-semibold text-secondary mb-2">Foto Kondisi Kembali</div>
        @if ($borrowing->photo_after)
            <img src="{{ asset('storage/' . $borrowing->photo_after) }}" alt="Foto kembali" class="pk-photo-frame">
        @else
            <div class="pk-photo-empty">Belum ada foto pengembalian.</div>
        @endif
    </div>
</div>

@if (auth()->user()->role === 'admin' && $borrowing->status === 'Disetujui')
    <form
        method="POST"
        action="{{ route('admin.peminjaman.return', $borrowing) }}"
        enctype="multipart/form-data"
        class="pk-card p-4 row g-3 no-print">
        @csrf
        <div class="col-md-6">
            <label class="form-label fw-semibold">Upload Foto Kondisi Kembali</label>
            <input
                type="file"
                name="photo_after"
                accept="image/jpg,image/jpeg,image/png,image/webp"
                class="form-control"
                required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Kondisi Akhir Item</label>
            <select name="condition_status" class="form-select" required>
                <option value="Baik">Baik (Kembali Tersedia)</option>
                <option value="Perlu Cek">Perlu Cek (Ditandai Tidak Tersedia)</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Catatan Pengembalian</label>
            <textarea
                name="return_notes"
                rows="2"
                class="form-control"
                placeholder="Catatan kelengkapan atau kondisi..."></textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn pk-btn-emerald">
                Konfirmasi Kembali
            </button>
        </div>
    </form>
@endif
@endsection
