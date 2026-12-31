@extends('layouts.app', ['title' => 'Pengajuan Saya'])

@section('content')
@if ($receipt)
    <div class="card border-primary mb-4 shadow-sm">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:#1E3A8A;">
            <span class="fw-semibold">Bukti Form Peminjaman — {{ $receipt->code }}</span>
            <div class="d-flex gap-2">
                <a href="{{ route('peminjaman.receipt', $receipt) }}" class="btn btn-sm btn-light">Halaman Cetak</a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-light">Cetak Cepat</button>
            </div>
        </div>
        <div class="card-body small row g-2">
            <div class="col-md-4"><strong>Peminjam:</strong> {{ $receipt->user->name }}</div>
            <div class="col-md-4"><strong>Item:</strong> {{ $receipt->item->name }}</div>
            <div class="col-md-4"><strong>Status:</strong> {{ $receipt->status }}</div>
            <div class="col-md-6">
                <strong>Periode:</strong> {{ $receipt->start_date->format('d/m/Y') }} - {{ $receipt->end_date->format('d/m/Y') }}
            </div>
            <div class="col-md-6"><strong>Tujuan:</strong> {{ $receipt->purpose }}</div>
        </div>
    </div>
@endif

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('peminjaman.create') }}" class="btn btn-sm btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">
        + Ajukan Peminjaman
    </a>
</div>

<div class="bg-white rounded border table-responsive">
    <table class="table mb-0 align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Item</th>
                <th>Periode</th>
                <th>Lokasi &amp; Jam Ambil</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $b)
                @php
                    $badgeClass = match ($b->status) {
                        'Disetujui'                    => 'bg-success',
                        'Diambil'                      => 'bg-info text-dark',
                        'Menunggu Verifikasi Kembali' => 'bg-secondary',
                        'Ditolak'                      => 'bg-danger',
                        'Dikembalikan'                 => 'bg-primary',
                        default                        => 'bg-warning text-dark',
                    };
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $b->code }}</td>
                    <td>{{ $b->item->name }}</td>
                    <td class="small">{{ $b->start_date->format('d/m/Y') }} - {{ $b->end_date->format('d/m/Y') }}</td>
                    <td class="small">
                        @if ($b->pickup_location || $b->pickup_time)
                            <div><strong>{{ $b->pickup_location ?? '-' }}</strong></div>
                            <div>{{ $b->pickup_time ? \Illuminate\Support\Str::of($b->pickup_time)->substr(0, 5) . ' WIB' : '-' }}</div>
                        @else
                            <span class="text-secondary">Menunggu ACC</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $badgeClass }}">{{ $b->status }}</span>
                        @if ($b->status === 'Ditolak' && $b->rejection_reason)
                            <div class="small text-danger mt-1">Alasan: {{ $b->rejection_reason }}</div>
                        @endif
                    </td>
                    <td class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('peminjaman.receipt', $b) }}" class="btn btn-sm btn-outline-primary">Bukti Form</a>
                        @if (in_array($b->status, ['Disetujui', 'Diambil', 'Menunggu Verifikasi Kembali', 'Dikembalikan'], true))
                            <a href="{{ route('peminjaman.pdf', $b) }}" class="btn btn-sm btn-success" style="background:#10B981;border-color:#10B981;">
                                Unduh PDF
                            </a>
                        @endif
                        <a href="{{ route('peminjaman.show', $b) }}" class="btn btn-sm btn-outline-dark">Detail &amp; Kembali</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">Belum ada pengajuan peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
