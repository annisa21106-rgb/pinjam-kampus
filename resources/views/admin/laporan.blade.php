@extends('layouts.app', ['title' => 'Laporan Bulanan (Admin)'])

@section('content')
<form method="GET" action="{{ route('admin.laporan.index') }}" class="pk-card pk-filter-bar">
    <div>
        <select name="month" class="form-select">
            <option value="">Semua Bulan</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" @selected((string) $month === (string) $m)>
                    Bulan {{ $m }}
                </option>
            @endfor
        </select>
    </div>
    <div>
        <input
            type="number"
            name="year"
            value="{{ $year }}"
            class="form-control"
            min="2024"
            max="2035">
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="submit" class="btn pk-btn-navy">Filter</button>
        <a
            href="{{ route('admin.laporan.export', ['month' => $month, 'year' => $year]) }}"
            class="btn pk-btn-emerald">
            Export Excel
        </a>
    </div>
</form>

<div class="pk-card pk-table-wrap">
    <table class="pk-table">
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
                @php
                    $badgeClass = match ($b->status) {
                        'Disetujui' => 'pk-badge--approved',
                        'Ditolak' => 'pk-badge--rejected',
                        'Dikembalikan' => 'pk-badge--returned',
                        default => 'pk-badge--waiting',
                    };
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $b->code }}</td>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ $b->item->name }}</td>
                    <td class="small">{{ $b->start_date->format('d/m/Y') }} - {{ $b->end_date->format('d/m/Y') }}</td>
                    <td class="small">{{ $b->purpose }}</td>
                    <td><span class="pk-badge {{ $badgeClass }}">{{ $b->status }}</span></td>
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
