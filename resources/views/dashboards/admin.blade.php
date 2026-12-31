@extends('layouts.app', ['title' => 'Dashboard Admin'])

@section('content')
@php
    use App\Models\Item;
    use App\Models\Borrowing;

    $totalItem = Item::count();
    $totalKategori = Item::distinct('category')->count('category');
    $tersedia = Item::where('is_available', true)->count();
    $menunggu = Borrowing::where('status', 'Menunggu')->count();
    $dipinjam = Borrowing::where('status', 'Disetujui')->count();
    $antrean = Borrowing::with(['user', 'item'])->latest()->take(5)->get();
@endphp

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="text-uppercase small fw-semibold" style="color:#1E3A8A; letter-spacing:.5px;">PORTAL ADMIN</div>
        <h2 class="fw-bold mb-1" style="font-size:34px;">Dashboard Admin</h2>
        <p class="text-secondary mb-0">Pantau inventaris dan aktivitas peminjaman kampus.</p>
    </div>
    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-primary px-4 py-2 fw-semibold"
       style="background:#1E3A8A;border-color:#1E3A8A;border-radius:10px;">
        → Buka Verifikasi
    </a>
</div>

{{-- Banner --}}
<div class="rounded-4 p-4 mb-4 text-white d-flex flex-wrap justify-content-between align-items-center"
     style="background: linear-gradient(135deg,#1E3A8A,#2748A8);">
    <div>
        <span class="badge rounded-pill mb-2" style="background:rgba(255,255,255,.18); font-weight:500;">
            RINGKASAN OPERASIONAL
        </span>
        <h3 class="fw-bold mb-1" style="font-size:28px;">Selamat datang, Admin.</h3>
        <p class="mb-0" style="color:rgba(255,255,255,.8);">Kelola aset kampus agar tetap siap dipakai bersama.</p>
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

{{-- KPI --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Total Item</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#EFF6FF;color:#1E3A8A;">
                    <i class="bi bi-box-seam"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($totalItem, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Dalam {{ $totalKategori }} kategori</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Tersedia</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#D1FAE5;color:#065F46;">
                    <i class="bi bi-check2"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($tersedia, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Siap dipinjam</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Menunggu verifikasi</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#FEF3C7;color:#B45309;">
                    <i class="bi bi-clock"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($menunggu, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Perlu ditinjau</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bg-white border rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small text-secondary fw-semibold">Sedang dipinjam</div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                      style="width:34px;height:34px;background:#EFF6FF;color:#1E3A8A;">
                    <i class="bi bi-file-earmark-text"></i>
                </span>
            </div>
            <div class="fw-bold" style="font-size:28px;">{{ str_pad($dipinjam, 2, '0', STR_PAD_LEFT) }}</div>
            <div class="small text-secondary">Perlu dipantau</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Antrean terbaru --}}
    <div class="col-lg-8">
        <div class="bg-white border rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Antrean terbaru</h5>
                <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-sm btn-light border">Lihat semua</a>
            </div>
            @forelse ($antrean as $b)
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
                        <div class="small text-secondary">{{ $b->user->name ?? '-' }} · {{ $b->code }}</div>
                    </div>
                    <span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2"
                          style="background:{{ $badge['bg'] }};color:{{ $badge['color'] }};font-weight:600;">
                        <span style="width:7px;height:7px;border-radius:50%;background:{{ $badge['dot'] }};"></span>
                        {{ $badge['label'] }}
                    </span>
                </div>
            @empty
                <div class="text-secondary small py-4 text-center">Belum ada antrean.</div>
            @endforelse
        </div>
    </div>

    {{-- Tren peminjaman (grafik sederhana via CSS) --}}
    <div class="col-lg-4">
        <div class="bg-white border rounded-4 p-4 h-100">
            <h5 class="fw-bold mb-1">Tren peminjaman</h5>
            <div class="small text-secondary mb-3">Jumlah transaksi · 6 bulan terakhir</div>

            @php
                $months = ['Jul','Agu','Sep','Okt','Nov','Des'];
                $bars = [3, 4, 5, 6, 6, 9]; // contoh tinggi bar; bisa diganti data nyata
                $max = max($bars);
            @endphp
            <div class="d-flex align-items-end justify-content-between gap-2" style="height:120px;">
                @foreach ($bars as $i => $val)
                    <div class="text-center flex-fill">
                        <div class="mx-auto rounded-top"
                             style="width:22px; height:{{ ($val/$max)*100 }}%; background:{{ $i == count($bars)-1 ? '#1E3A8A' : '#BFDBFE' }};"></div>
                        <div class="small text-secondary mt-1">{{ $months[$i] }}</div>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-light border mt-3 w-100">→ Lihat rekap</a>
        </div>
    </div>
</div>
@endsection
