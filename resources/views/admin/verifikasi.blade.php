@extends('layouts.app', ['title' => 'Verifikasi Admin'])

@section('content')
<div class="mb-4">
    <div class="text-uppercase small fw-semibold" style="color:#1E3A8A; letter-spacing:.5px;">PORTAL ADMIN</div>
    <h2 class="fw-bold mb-1" style="font-size:34px;">Verifikasi Admin</h2>
    <p class="text-secondary mb-0">Tinjau pengajuan, tentukan lokasi &amp; jam ambil, dan tindak lanjuti peminjaman aktif.</p>
</div>

{{-- Antrean verifikasi --}}
<div class="bg-white border rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Antrean verifikasi</h5>
        <span class="badge rounded-pill" style="background:#EFF6FF;color:#1E3A8A;font-weight:600;padding:8px 14px;">
            {{ now()->translatedFormat('F Y') }}
        </span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-secondary">
                    <th>ID</th>
                    <th>Barang / Peminjam</th>
                    <th>Periode</th>
                    <th>Jadwal Ambil</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrowings as $b)
                    @php
                        $badge = match ($b->status) {
                            'Disetujui'                    => ['label' => 'Disetujui', 'bg' => '#D1FAE5', 'color' => '#065F46'],
                            'Diambil'                      => ['label' => 'Diambil', 'bg' => '#E0F2FE', 'color' => '#075985'],
                            'Menunggu Verifikasi Kembali' => ['label' => 'Cek Kembali', 'bg' => '#EDE9FE', 'color' => '#5B21B6'],
                            'Ditolak'                      => ['label' => 'Ditolak', 'bg' => '#FEE2E2', 'color' => '#991B1B'],
                            'Dikembalikan'                 => ['label' => 'Dikembalikan', 'bg' => '#DBEAFE', 'color' => '#1E40AF'],
                            default                        => ['label' => 'Menunggu', 'bg' => '#FEF3C7', 'color' => '#92400E'],
                        };
                    @endphp
                    <tr>
                        <td class="small fw-semibold">{{ $b->code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $b->item->name ?? '-' }}</div>
                            <div class="small text-secondary">{{ $b->user->name ?? '-' }}</div>
                        </td>
                        <td class="small">{{ $b->start_date->format('d') }}–{{ $b->end_date->format('d M Y') }}</td>
                        <td class="small">
                            @if ($b->pickup_location || $b->pickup_time)
                                <div class="fw-semibold">{{ $b->pickup_location ?? '-' }}</div>
                                <div class="text-secondary">
                                    {{ $b->pickup_time ? \Illuminate\Support\Str::of($b->pickup_time)->substr(0, 5) . ' WIB' : '-' }}
                                </div>
                            @else
                                <span class="text-secondary">Belum diatur</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill" style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};">
                                {{ $badge['label'] }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap align-items-center">
                                @if ($b->status === 'Menunggu')
                                    <button type="button"
                                            class="btn btn-sm btn-primary"
                                            style="background:#1E3A8A;border-color:#1E3A8A;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#approveModal-{{ $b->id }}">
                                        Setujui
                                    </button>
                                    <form method="POST" action="{{ route('admin.peminjaman.reject', $b) }}" class="d-flex gap-1">
                                        @csrf
                                        <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Alasan..." required style="width:130px;">
                                        <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                    </form>
                                @elseif (in_array($b->status, ['Disetujui', 'Diambil', 'Menunggu Verifikasi Kembali', 'Dikembalikan'], true))
                                    <a href="{{ route('peminjaman.pdf', $b) }}" class="btn btn-sm btn-outline-secondary">Cetak PDF</a>
                                @endif
                                <a href="{{ route('peminjaman.show', $b) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pengajuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Peminjaman aktif --}}
<div class="bg-white border rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Peminjaman aktif &amp; pengembalian</h5>
        <span class="badge rounded-pill" style="background:#EFF6FF;color:#1E3A8A;font-weight:600;padding:8px 14px;">
            TINDAK LANJUT
        </span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-secondary">
                    <th>ID</th>
                    <th>Barang / Peminjam</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrowings->whereIn('status', ['Disetujui', 'Diambil', 'Menunggu Verifikasi Kembali']) as $b)
                    <tr>
                        <td class="small fw-semibold">{{ $b->code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $b->item->name ?? '-' }}</div>
                            <div class="small text-secondary">{{ $b->user->name ?? '-' }}</div>
                        </td>
                        <td class="small">{{ $b->start_date->format('d') }}–{{ $b->end_date->format('d M Y') }}</td>
                        <td class="small fw-semibold">{{ $b->status }}</td>
                        <td class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('peminjaman.show', $b) }}" class="btn btn-sm btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">
                                Proses
                            </a>
                            <a href="{{ route('peminjaman.show', $b) }}" class="btn btn-sm btn-outline-secondary">
                                Pengembalian
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada peminjaman aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal ACC (Lokasi & Jam Pengambilan) --}}
@foreach ($borrowings->where('status', 'Menunggu') as $b)
    <div class="modal fade" id="approveModal-{{ $b->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <form method="POST" action="{{ route('admin.peminjaman.approve', $b) }}">
                    @csrf
                    <div class="modal-header border-0 pb-1">
                        <h5 class="modal-title fw-bold">ACC &amp; Jadwal Ambil — {{ $b->code }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Lokasi Pengambilan</label>
                            <input type="text"
                                   name="pickup_location"
                                   class="form-control"
                                   value="{{ old('pickup_location', $b->pickup_location) }}"
                                   placeholder="Contoh: Ruang Sarpras Lt. 1"
                                   required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small">Jam Pengambilan</label>
                            <input type="time"
                                   name="pickup_time"
                                   class="form-control"
                                   value="{{ old('pickup_time', $b->pickup_time ? \Illuminate\Support\Str::of($b->pickup_time)->substr(0, 5) : '') }}"
                                   required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-semibold" style="background:#1E3A8A;border-color:#1E3A8A;">
                            Konfirmasi ACC
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
