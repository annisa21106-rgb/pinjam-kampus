@extends('layouts.app', ['title' => 'Verifikasi Peminjaman'])

@section('content')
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
                <th>Aksi</th>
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
                    <td class="small" style="max-width:220px;">{{ $b->purpose }}</td>
                    <td><span class="pk-badge {{ $badgeClass }}">{{ $b->status }}</span></td>
                    <td>
                        <div class="pk-action-stack">
                            <div class="pk-action-row">
                                @if ($b->status === 'Menunggu')
                                    <form method="POST" action="{{ route('admin.peminjaman.approve', $b) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm pk-btn-emerald">
                                            Setujui
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('peminjaman.show', $b) }}" class="btn btn-sm btn-outline-dark">
                                    Detail / Kembali
                                </a>
                            </div>
                            @if ($b->status === 'Menunggu')
                                <form method="POST" action="{{ route('admin.peminjaman.reject', $b) }}" class="pk-action-row">
                                    @csrf
                                    <input
                                        type="text"
                                        name="rejection_reason"
                                        class="form-control form-control-sm"
                                        placeholder="Alasan tolak..."
                                        required>
                                    <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">Belum ada pengajuan untuk diverifikasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
