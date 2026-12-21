@extends('layouts.app', ['title' => 'Laporan Bulanan (Admin)'])

@section('content')
<form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 bg-white p-3 rounded border mb-3">
    <div class="col-md-3">
        <select name="month" class="form-select">
            <option value="">Semua Bulan</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" @selected((string) $month === (string) $m)>
                    Bulan {{ $m }}
                </option>
            @endfor
        </select>
    </div>
    <div class="col-md-3">
        <input type="number" name="year" value="{{ $year }}" class="form-control" min="2024" max="2035">
    </div>
    <div class="col-md-6 d-flex gap-2">
        <button type="submit" class="btn btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">Filter</button>
        <a
            href="{{ route('admin.laporan.export', ['month' => $month, 'year' => $year]) }}"
            class="btn btn-success"
            style="background:#10B981;border-color:#10B981;">
            Export Excel
        </a>
    </div>
</form>

<div class="bg-white rounded border table-responsive">
    <table class="table mb-0 align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Item</th>
                <th>Periode</th>
                <th>Tujuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $b)
                <tr>
                    <td class="fw-semibold">{{ $b->code }}</td>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ $b->item->name }}</td>
                    <td class="small">{{ $b->start_date->format('d/m/Y') }} - {{ $b->end_date->format('d/m/Y') }}</td>
                    <td class="small">{{ $b->purpose }}</td>
                    <td><span class="badge bg-secondary">{{ $b->status }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">Tidak ada data laporan untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
