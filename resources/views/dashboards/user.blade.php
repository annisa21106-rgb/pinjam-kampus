@extends('layouts.app', ['title' => 'Dashboard User'])

@section('content')
<div class="d-flex justify-content-between align-items-center bg-white p-4 rounded border">
    <div>
        <div class="fw-semibold">Halo, {{ auth()->user()->name }}</div>
        <div class="small text-secondary">Cek katalog, ajukan peminjaman, dan lihat bukti form Anda.</div>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">+ Ajukan</a>
</div>
@endsection
