<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminBorrowingController extends Controller
{
    public function items(): View
    {
        $items = Item::query()->orderBy('name')->get();

        return view('admin.items', compact('items'));
    }

    public function updateItem(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:Alat,Ruangan'],
            'condition_status' => ['required', 'in:Baik,Perlu Cek'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $item->update([
            'category' => $validated['category'],
            'condition_status' => $validated['condition_status'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return back()->with('success', "Item {$item->name} berhasil diperbarui.");
    }

    public function verifikasi(): View
    {
        $borrowings = Borrowing::query()
            ->with(['item', 'user'])
            ->latest()
            ->get();

        return view('admin.verifikasi', compact('borrowings'));
    }

    public function approve(Borrowing $borrowing): RedirectResponse
    {
        $borrowing->update([
            'status' => 'Disetujui',
            'rejection_reason' => null,
        ]);

        return back()->with('success', "Pengajuan {$borrowing->code} disetujui.");
    }

    public function reject(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $borrowing->update([
            'status' => 'Ditolak',
            'rejection_reason' => trim($validated['rejection_reason']),
        ]);

        return back()->with('success', "Pengajuan {$borrowing->code} ditolak.");
    }

    public function showReturn(Request $request, Borrowing $borrowing): View
    {
        $user = $request->user();
        abort_unless($borrowing->user_id === $user->id || $user->role === 'admin', 403);

        $borrowing->load(['item', 'user']);

        return view('peminjaman.show', compact('borrowing'));
    }

    public function confirmReturn(Request $request, Borrowing $borrowing): RedirectResponse
    {
        abort_unless($borrowing->status === 'Disetujui', 422, 'Hanya peminjaman berstatus Disetujui yang bisa dikembalikan.');

        $validated = $request->validate([
            'photo_after' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'condition_status' => ['required', 'in:Baik,Perlu Cek'],
            'return_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $photoPath = $request->file('photo_after')->store('borrowings/after', 'public');

        $borrowing->update([
            'photo_after' => $photoPath,
            'return_notes' => $validated['return_notes'] ?? null,
            'status' => 'Dikembalikan',
        ]);

        $borrowing->item->update([
            'condition_status' => $validated['condition_status'],
            'is_available' => $validated['condition_status'] === 'Baik',
        ]);

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', "Pengembalian {$borrowing->code} berhasil dikonfirmasi.");
    }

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
            fputcsv($out, [
                'Kode',
                'Peminjam',
                'Email',
                'Item',
                'Kategori',
                'Mulai',
                'Selesai',
                'Tujuan',
                'Status',
                'Catatan Kembali',
            ]);

            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->code,
                    $r->user->name,
                    $r->user->email,
                    $r->item->name,
                    $r->item->category,
                    $r->start_date->toDateString(),
                    $r->end_date->toDateString(),
                    $r->purpose,
                    $r->status,
                    $r->return_notes ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
