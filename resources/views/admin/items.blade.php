@extends('layouts.app', ['title' => 'Item & Kategori'])

@section('content')
<div class="mb-4">
    <div class="text-uppercase small fw-semibold" style="color:#1E3A8A; letter-spacing:.5px;">PORTAL ADMIN</div>
    <h2 class="fw-bold mb-1" style="font-size:34px;">Item &amp; Kategori</h2>
    <p class="text-secondary mb-0">Kelola inventaris, kategori, dan ketersediaan barang.</p>
</div>

@if (session('success'))
    <div class="alert alert-success rounded-3">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Daftar item --}}
<div class="bg-white border rounded-4 p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar item</h5>
        <a href="{{ route('admin.items.create') }}" class="btn btn-primary btn-sm fw-semibold"
           style="background:#1E3A8A;border-color:#1E3A8A;">
            + Tambah Item
        </a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-secondary">
                    <th>Nama Item</th>
                    <th>Kategori</th>
                    <th>Kondisi</th>
                    <th>Stok</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->name }}</td>
                        <td>{{ $item->category }}</td>
                        <td>{{ $item->condition_status }}</td>
                        <td>{{ $item->stock ?? 0 }}</td>
                        <td>
                            @if ($item->is_available && ($item->stock ?? 0) > 0)
                                <span class="badge rounded-pill" style="background:#D1FAE5;color:#065F46;">● Tersedia</span>
                            @else
                                <span class="badge rounded-pill" style="background:#FEE2E2;color:#991B1B;">● Tidak tersedia</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form method="POST"
                                      action="{{ route('admin.items.destroy', $item) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus item {{ addslashes($item->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada item.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Kategori item --}}
<div class="bg-white border rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Kategori item</h5>
        <button type="button" class="btn btn-primary btn-sm fw-semibold"
                data-bs-toggle="modal" data-bs-target="#addCategoryModal"
                style="background:#1E3A8A;border-color:#1E3A8A;">
            + Tambah Kategori
        </button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="small text-secondary">
                    <th>Nama Kategori</th>
                    <th>Jumlah Item</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $cat)
                    @php
                        $itemCount = $items->where('category', $cat->name)->count();
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $cat->name }}</td>
                        <td>{{ $itemCount }} item</td>
                        <td>
                            <form method="POST"
                                  action="{{ route('admin.categories.destroy', $cat) }}"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($cat->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        @disabled($itemCount > 0)
                                        title="{{ $itemCount > 0 ? 'Masih digunakan item' : 'Hapus kategori' }}">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Kategori --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-body p-4">
                <h5 class="fw-bold mb-3">Tambah Kategori</h5>
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Presentasi" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
