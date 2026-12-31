<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminBorrowingController extends Controller
{
    // === KELOLA ITEM ===
    public function items(): View
    {
        $items = Item::query()->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.items', compact('items', 'categories'));
    }

    public function createItem(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.items_create', compact('categories'));
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'category'         => ['required', 'string', 'max:255'],
            'condition_status' => ['required', 'in:Sangat Baik,Baik,Kurang Baik'],
            'stock'            => ['required', 'integer', 'min:0'],
            'photo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('items', 'public');
        }

        Item::create([
            'name'             => $validated['name'],
            'category'         => $validated['category'],
            'condition_status' => $validated['condition_status'],
            'stock'            => $validated['stock'],
            'is_available'     => $validated['stock'] > 0 && $validated['condition_status'] !== 'Kurang Baik',
            'photo'            => $photoPath,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item berhasil ditambahkan.');
    }

    public function editItem(Item $item): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.items_edit', compact('item', 'categories'));
    }

    public function updateItem(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'category'         => ['required', 'string', 'max:255'],
            'condition_status' => ['required', 'in:Sangat Baik,Baik,Kurang Baik'],
            'stock'            => ['required', 'integer', 'min:0'],
            'is_available'     => ['nullable', 'boolean'],
            'photo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $isAvailable = ($validated['stock'] > 0 && $validated['condition_status'] !== 'Kurang Baik')
            ? (bool) $request->boolean('is_available', true)
            : false;

        $data = [
            'name'             => $validated['name'],
            'category'         => $validated['category'],
            'condition_status' => $validated['condition_status'],
            'stock'            => $validated['stock'],
            'is_available'     => $isAvailable,
        ];

        if ($request->hasFile('photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $data['photo'] = $request->file('photo')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.items.index')->with('success', "Item {$item->name} berhasil diperbarui.");
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        Category::create(['name' => $validated['name']]);

        return redirect()->route('admin.items.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // === VERIFIKASI ===
    public function verifikasi(): View
    {
        $borrowings = Borrowing::query()->with(['item', 'user'])->latest()->get();
        return view('admin.verifikasi', compact('borrowings'));
    }

    public function approve(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'pickup_location' => ['required', 'string', 'max:255'],
            'pickup_time'     => ['required', 'date_format:H:i'],
        ]);

        $borrowing->update([
            'status'           => 'Disetujui',
            'rejection_reason' => null,
            'pickup_location'  => trim($validated['pickup_location']),
            'pickup_time'      => $validated['pickup_time'],
        ]);

        return back()->with('success', "Pengajuan {$borrowing->code} disetujui. Lokasi & jam ambil diteruskan ke user.");
    }

    public function reject(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $borrowing->update([
            'status'           => 'Ditolak',
            'rejection_reason' => trim($validated['rejection_reason']),
        ]);

        return back()->with('success', "Pengajuan {$borrowing->code} ditolak.");
    }

    // === SERAH-TERIMA: FOTO KONDISI AWAL SAAT DIAMBIL ===
    public function confirmPickup(Request $request, Borrowing $borrowing): RedirectResponse
    {
        abort_unless($borrowing->status === 'Disetujui', 422, 'Hanya pengajuan Disetujui yang bisa diserahkan.');

        $validated = $request->validate([
            'photo_before' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPath = $request->file('photo_before')->store('borrowings/before', 'public');

        $borrowing->update([
            'photo_before' => $photoPath,
            'picked_up_at' => now(),
            'picked_up_by' => $request->user()->id,
            'status'       => 'Diambil',
        ]);

        return back()->with('success', "Foto kondisi awal {$borrowing->code} tersimpan. Barang resmi diserahkan.");
    }

    // === DETAIL & PENGEMBALIAN ===
    public function showReturn(Request $request, Borrowing $borrowing): View
    {
        $user = $request->user();
        abort_unless($borrowing->user_id === $user->id || $user->role === 'admin', 403);
        $borrowing->load(['item', 'user']);
        return view('peminjaman.show', compact('borrowing'));
    }

    public function confirmReturn(Request $request, Borrowing $borrowing): RedirectResponse
    {
        abort_unless(in_array($borrowing->status, ['Diambil', 'Menunggu Verifikasi Kembali'], true), 422, 'Status peminjaman belum siap dikonfirmasi kembali.');

        $validated = $request->validate([
            'photo_after'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'condition_status' => ['required', 'in:Sangat Baik,Baik,Kurang Baik'],
            'return_notes'     => ['nullable', 'string', 'max:500'],
        ]);

        $photoPath = $borrowing->photo_after;
        if ($request->hasFile('photo_after')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo_after')->store('borrowings/after', 'public');
        }

        abort_unless(!empty($photoPath), 422, 'Foto kondisi kembali wajib ada sebelum konfirmasi.');

        $borrowing->update([
            'photo_after'  => $photoPath,
            'return_notes' => $validated['return_notes'] ?? $borrowing->return_notes,
            'returned_at'  => $borrowing->returned_at ?? now(),
            'status'       => 'Dikembalikan',
        ]);

        $borrowing->item->update([
            'condition_status' => $validated['condition_status'],
            'is_available'     => in_array($validated['condition_status'], ['Sangat Baik', 'Baik'], true),
        ]);

        return redirect()->route('admin.laporan.index')->with('success', "Pengembalian {$borrowing->code} berhasil dikonfirmasi.");
    }

    // === LAPORAN ===
    public function report(Request $request): View
    {
        $month = $request->query('month');
        $year = $request->query('year', now()->year);

        $borrowings = Borrowing::query()
            ->with(['item', 'user'])
            ->when($month, fn ($q) => $q->whereMonth('start_date', $month))
            ->when($year, fn ($q) => $q->whereYear('start_date', $year))
            ->latest()
            ->get();

        return view('admin.laporan', compact('borrowings', 'month', 'year'));
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $month = $request->query('month');
        $year = $request->query('year', now()->year);

        $rows = Borrowing::query()
            ->with(['item', 'user'])
            ->when($month, fn ($q) => $q->whereMonth('start_date', $month))
            ->when($year, fn ($q) => $q->whereYear('start_date', $year))
            ->latest()
            ->get();

        $filename = 'laporan-pinjam-kampus-' . ($year ?: 'all') . ($month ? "-{$month}" : '') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode','Peminjam','Email','Item','Kategori','Mulai','Selesai','Tujuan','Status','Catatan Kembali']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->code, $r->user->name, $r->user->email, $r->item->name, $r->item->category,
                    $r->start_date->toDateString(), $r->end_date->toDateString(),
                    $r->purpose, $r->status, $r->return_notes ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroyItem(Item $item): RedirectResponse
    {
        $hasActiveBorrowing = Borrowing::query()
            ->where('item_id', $item->id)
            ->whereIn('status', ['Menunggu', 'Disetujui', 'Diambil', 'Menunggu Verifikasi Kembali'])
            ->exists();

        if ($hasActiveBorrowing) {
            return back()->with('error', "Item {$item->name} tidak bisa dihapus karena masih ada peminjaman aktif.");
        }

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $name = $item->name;
        $item->delete();

        return redirect()->route('admin.items.index')->with('success', "Item {$name} berhasil dihapus.");
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $usedCount = Item::query()
            ->where('category', $category->name)
            ->count();

        if ($usedCount > 0) {
            return back()->with('error', "Kategori {$category->name} tidak bisa dihapus karena masih dipakai {$usedCount} item.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.items.index')->with('success', "Kategori {$name} berhasil dihapus.");
    }
}
