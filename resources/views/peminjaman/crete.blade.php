@extends('layouts.app', ['title' => 'Form Peminjaman'])

@section('content')
<form
    method="POST"
    action="{{ route('peminjaman.store') }}"
    enctype="multipart/form-data"
    class="bg-white p-4 rounded border row g-3">
    @csrf

    <div class="col-md-6">
        <label class="form-label fw-semibold">Item Alat / Ruangan</label>
        <select name="item_id" class="form-select" required>
            @foreach ($items as $item)
                <option value="{{ $item->id }}" @selected((int) old('item_id', $selectedItemId) === $item->id)>
                    {{ $item->name }} ({{ $item->category }}) {{ $item->is_available ? '' : '- Tidak Tersedia' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Tanggal Mulai</label>
        <input
            type="date"
            name="start_date"
            value="{{ old('start_date', $startDate) }}"
            class="form-control"
            required>
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold">Tanggal Selesai</label>
        <input
            type="date"
            name="end_date"
            value="{{ old('end_date', $endDate) }}"
            class="form-control"
            required>
    </div>

    <div class="col-12">
        <div class="p-3 rounded border bg-light">
            <div class="small fw-semibold mb-2" style="color:#1E3A8A;">
                Kalender Jadwal Terpakai (Item Terpilih)
            </div>
            @if ($bookedRanges->isEmpty())
                <div class="small text-secondary">Belum ada jadwal aktif pada item ini.</div>
            @else
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($bookedRanges as $range)
                        <span class="badge bg-warning text-dark">
                            {{ $range['start'] }} s/d {{ $range['end'] }} ({{ $range['status'] }})
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Tujuan Peminjaman</label>
        <textarea
            name="purpose"
            rows="3"
            class="form-control"
            placeholder="Ketik tujuan peminjaman secara bebas (contoh: Praktikum Basis Data, Seminar UKM, Rapat Divisi)..."
            required>{{ old('purpose') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Foto Kondisi Awal</label>
        <input
            type="file"
            name="photo_before"
            id="photoBeforeInput"
            accept="image/jpg,image/jpeg,image/png,image/webp"
            class="form-control"
            required>
        <div class="mt-2">
            <img
                id="photoBeforePreview"
                alt="Preview foto kondisi awal"
                class="rounded border d-none"
                style="max-height:220px;object-fit:cover;">
        </div>
    </div>

    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">
            Kirim Pengajuan
        </button>
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

<script>
    document.getElementById('photoBeforeInput')?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        const preview = document.getElementById('photoBeforePreview');
        if (!file || !preview) return;

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
</script>
@endsection
