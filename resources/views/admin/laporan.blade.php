@extends('layouts.app', ['title' => 'Laporan Bulanan'])

@section('content')
@php
    $total = $borrowings->count();
    $dikembalikan = $borrowings->where('status', 'Dikembalikan')->count();
    $tingkat = $total > 0 ? round(($dikembalikan / $total) * 100) : 0;
@endphp

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="text-uppercase small fw-semibold" style="color:#1E3A8A; letter-spacing:.5px;">ANALITIK PEMINJAMAN</div>
        <h2 class="fw-bold mb-1" style="font-size:34px;">Laporan Bulanan</h2>
        <p class="text-secondary mb-0">Pantau aktivitas, tingkat pengembalian, dan pemakaian ulang.</p>
    </div>
    <a href="{{ route('admin.laporan.export', ['month' => $month, 'year' => $year]) }}"
       class="btn btn-primary px-4 py-2 fw-semibold"
       style="background:#1E3A8A;border-color:#1E3A8A;border-radius:10px;">
        ⬇ Export Excel
    </a>
</div>

<form method="GET" action="{{ route('admin.laporan.index') }}" class="bg-white border rounded-4 p-3 mb-4 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
        <span class="small text-secondary fw-semibold">Periode</span>
        <select name="month" class="form-select form-select-sm" style="width:180px;">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" @selected((string) $month === (string) $m)>
                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }} {{ $year }}
                </option>
            @endfor
        </select>
        <input type="number" name="year" value="{{ $year }}" class="form-control form-control-sm" style="width:100px;">
        <button class="btn btn-sm btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">Filter</button>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">← Dashboard</a>
</form>

{{-- KPI --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="small text-secondary fw-semibold">Total peminjaman</div>
            <div class="fw-bold" style="font-size:28px;">{{ $total }}</div>
            <div class="small text-secondary">Transaksi pada periode terpilih</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="small text-secondary fw-semibold">Barang dikembalikan</div>
            <div class="fw-bold" style="font-size:28px;">{{ $dikembalikan }}</div>
            <div class="small text-secondary">Kembali ke inventaris</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="small text-secondary fw-semibold">Tingkat pengembalian</div>
            <div class="fw-bold" style="font-size:28px;">{{ $tingkat }}%</div>
            <div class="small text-secondary">Dari total peminjaman</div>
        </div>
    </div>
</div>

{{-- Rincian transaksi --}}
<div class="bg-white border rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Rincian transaksi</h5>
        <span class="badge rounded-pill" style="background:#EFF6FF;color:#1E3A8A;font-weight:600;padding:8px 14px;">
            {{ \Carbon\Carbon::create()->month((int)$month)->translatedFormat('F') }} {{ $year }}
        </span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-secondary">
                    <th>ID</th>
                    <th>Barang</th>
                    <th>Peminjam</th>
                    <th>Periode</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrowings as $b)
                    @php
                        $badge = match ($b->status) {
                            'Disetujui' => ['label' => 'Disetujui', 'bg' => '#D1FAE5', 'color' => '#065F46'],
                            'Ditolak' => ['label' => 'Ditolak', 'bg' => '#FEE2E2', 'color' => '#991B1B'],
                            'Dikembalikan' => ['label' => 'Dikembalikan', 'bg' => '#DBEAFE', 'color' => '#1E40AF'],
                            default => ['label' => 'Menunggu', 'bg' => '#FEF3C7', 'color' => '#92400E'],
                        };
                    @endphp
                    <tr>
                        <td class="small fw-semibold">{{ $b->code }}</td>
                        <td class="fw-semibold">{{ $b->item->name ?? '-' }}</td>
                        <td>{{ $b->user->name ?? '-' }}</td>
                        <td class="small">{{ $b->start_date->format('d') }}–{{ $b->end_date->format('d M Y') }}</td>
                        <td><span class="badge rounded-pill" style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};">{{ $badge['label'] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada data laporan untuk periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Banner SDG --}}
<div class="rounded-4 p-3" style="background:#D1FAE5; color:#065F46;">
    <div class="fw-bold">SDG 4 &amp; 12 · Dampak pemakaian bersama</div>
    <div class="small">Peminjaman memperluas akses alat belajar dan membantu memperpanjang usia pakai inventaris kampus.</div>
</div>
@endsection
