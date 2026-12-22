@extends('layouts.app', ['title' => 'Dashboard Admin'])

@section('content')
<div class="bg-white p-4 rounded border">
    <div class="fw-semibold">Halo, {{ auth()->user()->name }}</div>
    <div class="small text-secondary">Kelola ketersediaan item, verifikasi pengajuan, proses pengembalian, dan ekspor laporan bulanan.</div>
</div>
@endsection
