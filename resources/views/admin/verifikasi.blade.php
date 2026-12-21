@extends('layouts.app', ['title' => 'Verifikasi Peminjaman'])

@section('content')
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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $b)
                @php
                    $badgeClass = match ($b->status) {
                        'Disetujui' => 'bg-success',
                        'Ditolak' => 'bg-danger',
                        'Dikembalikan' => 'bg-primary',
                        default => 'bg-warning text-dark',
                    };
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $b->code }}</td>
                    <td>{{ $b->user->name }}</td>
                    <td>{{ $b->item->name }}</td>
                    <td class="small">{{ $b->start_date->format('d/m/Y') }} - {{ $b->end_date->format('d/m/Y') }}</td>
                    <td class="small" style="max-width:220px;">{{ $b->purpose }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $b->status }}</span></td>
                    <td>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex gap-1 flex-wrap">
                                @if ($b->status === 'Menunggu')
                                    <form method="POST" action="{{ route('admin.peminjaman.approve', $b) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" style="background:#10B981;border-color:#10B981;">
                                            Setujui
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('peminjaman.show', $b) }}" class="btn btn-sm btn-outline-dark">
                                    Detail / Kembali
                                </a>
                            </div>
                            @if ($b->status === 'Menunggu')
                                <form method="POST" action="{{ route('admin.peminjaman.reject', $b) }}" class="d-flex gap-1">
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
