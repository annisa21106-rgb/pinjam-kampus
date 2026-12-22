@extends('layouts.app', ['title' => "Bukti Form {$borrowing->code}"])

@section('content')
<div class="card p-4 bg-white border">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h5 fw-bold mb-0">Bukti Form Peminjaman</h2>
            <div class="small text-secondary">Kode: {{ $borrowing->code }}</div>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">
            Cetak Bukti
        </button>
    </div>

    <hr>

    <div class="row g-3 small">
        <div class="col-md-6"><strong>Nama Peminjam:</strong> {{ $borrowing->user->name }}</div>
        <div class="col-md-6"><strong>Email:</strong> {{ $borrowing->user->email }}</div>
        <div class="col-md-6"><strong>Item:</strong> {{ $borrowing->item->name }} ({{ $borrowing->item->category }})</div>
        <div class="col-md-6"><strong>Status:</strong> {{ $borrowing->status }}</div>
        <div class="col-md-6">
            <strong>Tanggal Pinjam:</strong> {{ $borrowing->start_date->format('d/m/Y') }} - {{ $borrowing->end_date->format('d/m/Y') }}
        </div>
        <div class="col-12"><strong>Tujuan Peminjaman:</strong><br>{{ $borrowing->purpose }}</div>
        <div class="col-12">
            <strong>Foto Kondisi Awal:</strong><br>
            <img src="{{ asset('storage/' . $borrowing->photo_before) }}" alt="Foto awal" class="mt-2 rounded border" style="max-height:260px;">
        </div>
    </div>
</div>
@endsection
