@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
@php
    use App\Models\Borrowing;
    $userId = auth()->id();
    $borrowings = Borrowing::with('item')
        ->where('user_id', $userId)
        ->latest()
        ->get();
    $countMenunggu = $borrowings->where('status', 'Menunggu')->count();
    $countDisetujui = $borrowings->where('status', 'Disetujui')->count();
    $countDitolak = $borrowings->where('status', 'Ditolak')->count();
    $countTotal = $borrowings->count();
@endphp

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="text-uppercase small fw-semibold" style="color:#1E3A8A; letter-spacing:.5px;">PORTAL PEMINJAMAN</div>
        <h2 class="fw-bold mb-1" style="font-size:34px;">Dashboard</h2>
        <p class="text-secondary mb-0">Ringkasan aktivitas dan peminjaman Anda.</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary px-4 py-2 fw-semibold"
       style="background:#1E3A8A;border-color:#1E3A8A;border-radius:10px;">
        + Ajukan
    </a>
</div>

{{-- Banner --}}
<div class="rounded-4 p-4 mb-4 text-white d-flex flex-wrap justify-content-between align-items-center"
     style="background: linear-gradient(135deg,#1E3A8A,#2748A8);">
    <div>
        <span class="badge rounded-pill mb-2" style="background:rgba(255,255,255,.18); font-weight:500;">
            KAMPUS SIRKULAR
        </span>
        <h3 class="fw-bold mb-1" style="font-size:28px;">
            Halo, {{ auth()->user()->name }}! <span>👋</span>
        </h3>
        <p class="mb-0" style="color:rgba(255,255,255,.8);">Pinjam seperlunya, kembalikan tepat waktu.</p>
    </div>
    <div class="rounded-3 px-3 py-2 d-flex align-items-center gap-2"
         style="background:rgba(255,255,255,.12);">
        <i class="bi bi-leaf"></i>
        <div class="small">
            <div class="fw-semibold">SDG 04 / SDG 12</div>
            <div style="color:rgba(255,255,255,.8);">Berbagi aset, kurangi limbah.</div>
        </div>
    </div>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Pengajuan saya</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#EFF6FF;color:#1E3A8A;">
                    <i class="bi bi-file-earmark-text"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($countTotal, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Pada {{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Menunggu</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#FEF3C7;color:#B45309;">
                    <i class="bi bi-clock"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($countMenunggu, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Dalam tinjauan admin</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Disetujui</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#D1FAE5;color:#065F46;">
                    <i class="bi bi-check2"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($countDisetujui, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Dokumen siap dilihat</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Ditolak</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#FEE2E2;color:#991B1B;">
                    <i class="bi bi-box-arrow-right"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($countDitolak, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Alasan tersedia</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Aktivitas terbaru --}}
    <div class="col-lg-8">
        <div class="bg-white border rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Aktivitas terbaru</h5>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-light border">Lihat semua</a>
            </div>

            @forelse ($borrowings->take(5) as $b)
                @php
                    $badge = match ($b->status) {
                        'Disetujui' => ['label' => 'Disetujui', 'bg' => '#D1FAE5', 'color' => '#065F46', 'dot' => '#10B981'],
                        'Ditolak' => ['label' => 'Ditolak', 'bg' => '#FEE2E2', 'color' => '#991B1B', 'dot' => '#EF4444'],
                        'Dikembalikan' => ['label' => 'Dikembalikan', 'bg' => '#DBEAFE', 'color' => '#1E40AF', 'dot' => '#3B82F6'],
                        default => ['label' => 'Menunggu', 'bg' => '#FEF3C7', 'color' => '#92400E', 'dot' => '#F59E0B'],
                    };
                @endphp
                <div class="d-flex justify-content-between align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <div class="fw-semibold">{{ $b->item->name ?? '-' }}</div>
                        <div class="small text-secondary">
                            {{ $b->code }} · {{ $b->start_date->format('d') }}–{{ $b->end_date->format('d M Y') }}
                        </div>
                    </div>
                    <span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2"
                          style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};font-weight:600;">
                        <span style="width:7px;height:7px;border-radius:50%;background:{{ $badge['dot'] }};"></span>
                        {{ $badge['label'] }}
                    </span>
                </div>
            @empty
                <div class="text-secondary small py-4 text-center">Belum ada aktivitas peminjaman.</div>
            @endforelse
        </div>
    </div>

    {{-- Cara meminjam --}}
    <div class="col-lg-4">
        <div class="bg-white border rounded-4 p-4 h-100">
            <h5 class="fw-bold mb-3">Cara meminjam</h5>

            <div class="d-flex gap-3 mb-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold"
                      style="width:32px;height:32px;background:#EFF6FF;color:#1E3A8A;">01</span>
                <div>
                    <div class="fw-semibold">Pilih barang</div>
                    <div class="small text-secondary">Cek tanggal dan ketersediaan.</div>
                </div>
            </div>
            <div class="d-flex gap-3 mb-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold"
                      style="width:32px;height:32px;background:#EFF6FF;color:#1E3A8A;">02</span>
                <div>
                    <div class="fw-semibold">Ajukan peminjaman</div>
                    <div class="small text-secondary">Isi tujuan dan foto kondisi awal.</div>
                </div>
            </div>
            <div class="d-flex gap-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold"
                      style="width:32px;height:32px;background:#EFF6FF;color:#1E3A8A;">03</span>
                <div>
                    <div class="fw-semibold">Kembalikan barang</div>
                    <div class="small text-secondary">Unggah foto kondisi kembali.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
