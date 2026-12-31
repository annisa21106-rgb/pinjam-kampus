@extends('layouts.app', ['title' => 'Tambah Item'])

@section('content')
<div class="mb-4">
    <div class="text-uppercase small fw-semibold" style="color:#1E3A8A; letter-spacing:.5px;">PORTAL ADMIN</div>
    <h2 class="fw-bold mb-1" style="font-size:34px;">Tambah Item</h2>
    <p class="text-secondary mb-0">Tambahkan barang baru ke inventaris kampus.</p>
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
    <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Item</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama item" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="category" class="form-select" required>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->name }}" @selected(old('category') === $cat->name)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kondisi</label>
            <select name="condition_status" class="form-select" required>
                <option value="Sangat Baik" @selected(old('condition_status') === 'Sangat Baik')>Sangat Baik</option>
                <option value="Baik" @selected(old('condition_status', 'Baik') === 'Baik')>Baik</option>
                <option value="Kurang Baik" @selected(old('condition_status') === 'Kurang Baik')>Kurang Baik</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Stok</label>
            <input type="number" name="stock" min="0" class="form-control" value="{{ old('stock', 1) }}" required>
            <div class="form-text">Stok 0 otomatis ditandai "Tidak tersedia".</div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Foto Barang</label>
            <input type="file" name="photo" accept="image/*" class="form-control">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary fw-semibold px-4"
                    style="background:#1E3A8A;border-color:#1E3A8A;">
                Simpan
            </button>
            <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
