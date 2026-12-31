@extends('layouts.app', ['title' => 'Katalog'])

@section('content')
@php
    $kategoriList = $categories->toArray();
    foreach ($items->pluck('category')->unique() as $cat) {
        if (!in_array($cat, $kategoriList)) $kategoriList[] = $cat;
    }
@endphp

<div class="mb-4">
    <div class="text-uppercase small fw-semibold text-secondary" style="font-size:11px;letter-spacing:.05em;">Portal Peminjaman</div>
    <h1 class="h3 fw-bold mb-1">Katalog</h1>
    <p class="text-secondary small mb-0">Cari peralatan kampus dan cek ketersediaannya.</p>
</div>

<form method="GET" action="{{ route('katalog.index') }}" class="card-pk p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small text-secondary mb-1">Cari Item</label>
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Proyektor, Kamera...">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-secondary mb-1">Kategori</label>
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($kategoriList as $cat)
                    <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-secondary mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-secondary mb-1">Tanggal Selesai</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy flex-grow-1">Cek Ketersediaan</button>
            <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary rounded-3">Reset filter</a>
        </div>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h6 fw-bold mb-0">Peralatan kampus</h2>
    <span class="badge rounded-pill badge-soft-info px-3 py-2">Inventaris bersama</span>
</div>

<div class="row g-3">
    @forelse($items as $item)
        @php
            $isBooked = in_array($item->id, $bookedItemIds, true);
            $hasConflict = !$item->is_available || $isBooked;
            $alts = $alternativesByItem[$item->id] ?? collect();
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card-pk p-3 h-100 d-flex flex-column">

                {{-- Area gambar: klik untuk membuka modal --}}
                <div class="rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                     style="height:180px; background:#F1F5F9; cursor:pointer;"
                     data-bs-toggle="modal" data-bs-target="#imgModal{{ $item->id }}">
                    @if (!empty($item->photo))
                        <img src="{{ asset('storage/' . $item->photo) }}"
                             alt="{{ $item->name }}"
                             style="width:100%; height:100%; object-fit:cover; display:block;">
                    @else
                        <i class="bi bi-{{ $item->category === 'Ruangan' ? 'building' : 'camera' }} display-4 text-secondary opacity-50"></i>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge rounded-pill badge-soft-info">{{ $item->category }}</span>
                    @if($hasConflict)
                        <span class="badge rounded-pill badge-soft-warning">• Tidak tersedia</span>
                    @else
                        <span class="badge rounded-pill badge-soft-success">• Tersedia</span>
                    @endif
                </div>
                <h3 class="h6 fw-bold mb-1">{{ $item->name }}</h3>
                <p class="small text-secondary mb-3">Kondisi: {{ $item->condition_status }}</p>

                <div class="mt-auto">
                    @if(!$hasConflict)
                        <a href="{{ route('peminjaman.create', ['item_id' => $item->id, 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-navy w-100">
                            Pinjam
                        </a>
                    @else
                        <a href="{{ route('katalog.index', ['category' => $item->category]) }}" class="btn btn-outline-secondary w-100 rounded-3">
                            Alternatif
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Modal Preview Gambar --}}
        <div class="modal fade" id="imgModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 overflow-hidden">
                    <div class="modal-header border-0">
                        <h5 class="modal-title h6 fw-bold">{{ $item->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-0">
                        @if (!empty($item->photo))
                            <img src="{{ asset('storage/' . $item->photo) }}"
                                 alt="{{ $item->name }}"
                                 style="width:100%; max-height:70vh; object-fit:contain; display:block; background:#F1F5F9;">
                        @else
                            <div class="d-flex align-items-center justify-content-center" style="height:260px;background:#F1F5F9;">
                                <i class="bi bi-{{ $item->category === 'Ruangan' ? 'building' : 'camera' }} display-1 text-secondary opacity-50"></i>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-between">
                        <div class="small text-secondary">
                            Kategori: <strong>{{ $item->category }}</strong> · Kondisi: <strong>{{ $item->condition_status }}</strong>
                        </div>
                        @if(!$hasConflict)
                            <a href="{{ route('peminjaman.create', ['item_id' => $item->id, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
                               class="btn btn-navy px-4">
                                Pinjam
                            </a>
                        @else
                            <span class="badge rounded-pill badge-soft-warning">Tidak tersedia</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-pk p-5 text-center text-secondary">Belum ada item yang cocok dengan filter.</div>
        </div>
    @endforelse
</div>
@endsection
