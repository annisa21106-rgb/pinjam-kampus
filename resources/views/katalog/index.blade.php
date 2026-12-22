@extends('layouts.app', ['title' => 'Katalog Alat & Ruangan'])

@section('content')
<form method="GET" action="{{ route('katalog.index') }}" class="row g-2 bg-white p-3 rounded border mb-4">
    <div class="col-md-3">
        <label class="form-label small text-secondary mb-1">Cari Item</label>
        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="LCD, Kamera, Ruang...">
    </div>
    <div class="col-md-2">
        <label class="form-label small text-secondary mb-1">Kategori</label>
        <select name="category" class="form-select">
            <option value="">Semua</option>
            <option value="Alat" @selected($category === 'Alat')>Alat</option>
            <option value="Ruangan" @selected($category === 'Ruangan')>Ruangan</option>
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
    <div class="col-md-3 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1" style="background:#1E3A8A;border-color:#1E3A8A;">
            Cek Ketersediaan
        </button>
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@if ($startDate && $endDate)
    <div class="alert alert-info py-2 small">
        Menampilkan ketersediaan untuk rentang <strong>{{ $startDate }}</strong> s/d <strong>{{ $endDate }}</strong>.
    </div>
@endif

<div class="row g-3">
    @forelse ($items as $item)
        @php
            $isBooked = in_array($item->id, $bookedItemIds, true);
            $hasConflict = ! $item->is_available || $isBooked;
            $alts = $alternativesByItem[$item->id] ?? collect();
        @endphp

        <div class="col-md-4">
            <div class="card p-3 h-100 border">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <span class="badge bg-light text-dark border">{{ $item->category }}</span>
                    @if (! $item->is_available)
                        <span class="badge bg-danger">Tidak Tersedia</span>
                    @elseif ($isBooked)
                        <span class="badge bg-warning text-dark">Bentrok Jadwal</span>
                    @else
                        <span class="badge" style="background:#10B981;">Tersedia</span>
                    @endif
                </div>

                <h2 class="h6 fw-bold mb-1">{{ $item->name }}</h2>
                <div class="small text-secondary mb-3">Kondisi: {{ $item->condition_status }}</div>

                @if ($hasConflict)
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-warning mt-auto"
                        data-bs-toggle="modal"
                        data-bs-target="#altModal{{ $item->id }}">
                        Alternatif
                    </button>
                @else
                    <a
                        href="{{ route('peminjaman.create', [
                            'item_id' => $item->id,
                            'start_date' => $startDate,
                            'end_date' => $endDate,
                        ]) }}"
                        class="btn btn-sm btn-primary mt-auto"
                        style="background:#1E3A8A;border-color:#1E3A8A;">
                        Pinjam
                    </a>
                @endif
            </div>
        </div>

        @if ($hasConflict)
            <div class="modal fade" id="altModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title h6 fw-bold mb-0">Alternatif untuk {{ $item->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @forelse ($alts as $alt)
                                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                    <div>
                                        <div class="fw-semibold">{{ $alt->name }}</div>
                                        <div class="small text-secondary">{{ $alt->category }} · Kondisi: {{ $alt->condition_status }}</div>
                                    </div>
                                    <a
                                        href="{{ route('peminjaman.create', [
                                            'item_id' => $alt->id,
                                            'start_date' => $startDate,
                                            'end_date' => $endDate,
                                        ]) }}"
                                        class="btn btn-sm btn-success"
                                        style="background:#10B981;border-color:#10B981;">
                                        Pilih
                                    </a>
                                </div>
                            @empty
                                <div class="text-secondary small">
                                    Tidak ada item alternatif yang kosong pada kategori & rentang tanggal ini.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @empty
        <div class="col-12">
            <div class="bg-white p-4 rounded border text-center text-secondary">
                Tidak ada item yang cocok dengan filter.
            </div>
        </div>
    @endforelse
</div>
@endsection
