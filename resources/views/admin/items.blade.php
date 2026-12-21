@extends('layouts.app', ['title' => 'Kelola Item (Admin)'])

@section('content')
<div class="alert alert-light border small text-secondary mb-3">
    Mode kelola item terbatas pada pembaruan kategori, kondisi, dan ketersediaan (penambahan barang baru dinonaktifkan).
</div>

<div class="bg-white rounded border table-responsive">
    <table class="table mb-0 align-middle">
        <thead>
            <tr>
                <th>Nama Item</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Tersedia</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <form method="POST" action="{{ route('admin.items.update', $item) }}">
                        @csrf
                        @method('PATCH')
                        <td class="fw-semibold">{{ $item->name }}</td>
                        <td style="width:160px;">
                            <select name="category" class="form-select form-select-sm">
                                <option value="Alat" @selected($item->category === 'Alat')>Alat</option>
                                <option value="Ruangan" @selected($item->category === 'Ruangan')>Ruangan</option>
                            </select>
                        </td>
                        <td style="width:170px;">
                            <select name="condition_status" class="form-select form-select-sm">
                                <option value="Baik" @selected($item->condition_status === 'Baik')>Baik</option>
                                <option value="Perlu Cek" @selected($item->condition_status === 'Perlu Cek')>Perlu Cek</option>
                            </select>
                        </td>
                        <td style="width:110px;">
                            <div class="form-check form-switch">
                                <input
                                    type="checkbox"
                                    name="is_available"
                                    value="1"
                                    class="form-check-input"
                                    @checked($item->is_available)>
                            </div>
                        </td>
                        <td style="width:120px;">
                            <button type="submit" class="btn btn-sm btn-primary" style="background:#1E3A8A;border-color:#1E3A8A;">
                                Simpan
                            </button>
                        </td>
                    </form>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-secondary py-4">Belum ada data item.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
