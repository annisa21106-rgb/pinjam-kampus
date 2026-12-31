@extends('layouts.app', ['title' => 'Edit Item'])

@section('content')
<div class="mb-4">
    <div class="text-uppercase small fw-semibold" style="color:#1E3A8A; letter-spacing:.5px;">PORTAL ADMIN</div>
    <h2 class="fw-bold mb-1" style="font-size:34px;">Edit Item</h2>
    <p class="text-secondary mb-0">Perbarui data, kondisi, stok, dan foto inventaris.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white border rounded-4 p-4" style="max-width:760px;">
    <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Item</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="category" class="form-select" required>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->name }}" @selected(old('category', $item->category) === $cat->name)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kondisi</label>
            <select name="condition_status" class="form-select" required>
                <option value="Sangat Baik" @selected(old('condition_status', $item->condition_status) === 'Sangat Baik')>Sangat Baik</option>
                <option value="Baik" @selected(old('condition_status', $item->condition_status) === 'Baik')>Baik</option>
                <option value="Kurang Baik" @selected(old('condition_status', $item->condition_status) === 'Kurang Baik')>Kurang Baik</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Stok</label>
            <input type="number" name="stock" min="0" class="form-control" value="{{ old('stock', $item->stock ?? 0) }}" required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_available" value="1" id="isAvailableCheck"
                   @checked(old('is_available', $item->is_available))>
            <label class="form-check-label" for="isAvailableCheck">Tersedia untuk dipinjam</label>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Foto Barang</label>
            <input type="file" name="photo" accept="image/*" class="form-control mb-2">
            @if ($item->photo)
                <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}"
                     class="rounded border" style="max-height:160px;object-fit:contain;">
            @endif
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary fw-semibold px-4"
                    style="background:#1E3A8A;border-color:#1E3A8A;">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
