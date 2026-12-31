@extends('layouts.app', ['title' => 'Form Pinjam'])

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="text-uppercase small fw-semibold text-secondary" style="font-size:11px;letter-spacing:.05em;">PORTAL PEMINJAMAN</div>
        <h1 class="h3 fw-bold mb-1">Form Pinjam</h1>
        <p class="text-secondary small mb-0">Lengkapi data peminjaman barang Anda. Foto kondisi awal diinput admin saat pengambilan.</p>
    </div>
    <a href="{{ url()->previous() }}"
       class="btn px-3 py-2 fw-semibold"
       style="border:1px solid #CBD5E1; color:#1E3A8A; background:#fff; border-radius:10px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<form method="POST" action="{{ route('peminjaman.store') }}" class="row g-3">
    @csrf

    <div class="col-lg-8">
        <div class="bg-white border rounded-4 overflow-hidden p-0">

            @php
                $selectedItem = $items->firstWhere('id', (int) old('item_id', $selectedItemId));
            @endphp

            {{-- Thumbnail gambar: klik untuk buka modal --}}
            <div class="p-3">
                <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center"
                     style="height:240px; background:#F1F5F9; cursor:pointer;"
                     data-bs-toggle="modal" data-bs-target="#itemPhotoModal">
                    @if ($selectedItem && !empty($selectedItem->photo))
                        <img src="{{ asset('storage/' . $selectedItem->photo) }}"
                             alt="{{ $selectedItem->name }}"
                             style="max-width:100%; max-height:100%; width:auto; height:auto; object-fit:contain; display:block;">
                    @else
                        <i class="bi bi-{{ ($selectedItem->category ?? '') === 'Ruangan' ? 'building' : 'camera' }} display-1 text-secondary opacity-50"></i>
                    @endif
                </div>
                <div class="small text-secondary mt-2">Klik gambar untuk melihat ukuran penuh.</div>
            </div>

            <div class="p-4 pt-0">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Item Alat / Ruangan</label>
                    <select name="item_id" class="form-select" required>
                        @foreach ($items as $it)
                            <option value="{{ $it->id }}" @selected((int) old('item_id', $selectedItemId) === $it->id)>
                                {{ $it->name }} ({{ $it->category }}) {{ $it->is_available ? '' : '- Tidak Tersedia' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $startDate) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $endDate) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Tujuan Peminjaman</label>
                    <textarea name="purpose" rows="3" class="form-control"
                              placeholder="Ketik tujuan peminjaman secara bebas..." required>{{ old('purpose') }}</textarea>
                </div>

                <div class="alert alert-light border small text-secondary mb-4">
                    Setelah dikirim, pengajuan menunggu <strong>ACC admin</strong>. Tempat &amp; jam pengambilan akan tampil setelah disetujui, dan foto kondisi awal diinput admin saat serah-terima.
                </div>

                <button type="submit"
                        class="btn w-100 py-2 fw-semibold"
                        style="background:#1E3A8A; border-color:#1E3A8A; color:#fff; border-radius:10px;">
                    Kirim Pengajuan
                </button>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="bg-white border rounded-4 p-4">
            <div class="small fw-semibold mb-2" style="color:#1E3A8A;">Jadwal Terpakai</div>
            @if ($bookedRanges->isEmpty())
                <div class="small text-secondary">Belum ada jadwal aktif.</div>
            @else
                <div class="d-flex flex-column gap-2">
                    @foreach ($bookedRanges as $range)
                        <div class="badge bg-warning text-dark text-wrap text-start">
                            {{ $range['start'] }} s/d {{ $range['end'] }} ({{ $range['status'] }})
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</form>

{{-- MODAL GAMBAR ITEM (Header Putih, Gambar Lebar & Utuh) --}}
<div class="modal fade" id="itemPhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 900px;">
        <div class="modal-content border-0 rounded-3 overflow-hidden bg-white shadow-lg">
            <div class="modal-header border-0 bg-white px-4 pt-3 pb-2">
                <h5 class="modal-title h6 fw-bold text-dark">{{ $selectedItem->name ?? 'Gambar Item' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 d-flex align-items-center justify-content-center bg-white">
                @if ($selectedItem && !empty($selectedItem->photo))
                    <img src="{{ asset('storage/' . $selectedItem->photo) }}"
                         alt="{{ $selectedItem->name }}"
                         style="max-width:100%; max-height:80vh; width:auto; height:auto; object-fit:contain; display:block;">
                @else
                    <div class="d-flex align-items-center justify-content-center" style="height:50vh; width:100%; background:#F1F5F9;">
                        <i class="bi bi-{{ ($selectedItem->category ?? '') === 'Ruangan' ? 'building' : 'camera' }} display-1 text-secondary opacity-50"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
