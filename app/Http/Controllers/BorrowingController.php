<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $borrowings = Borrowing::query()
            ->with('item')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $receipt = null;
        if ($request->session()->has('receipt_id')) {
            $receipt = Borrowing::query()
                ->with(['item', 'user'])
                ->where('user_id', $request->user()->id)
                ->find($request->session()->get('receipt_id'));
        }

        return view('peminjaman.index', compact('borrowings', 'receipt'));
    }

    public function create(Request $request): View
    {
        $items = Item::query()->orderBy('name')->get();
        $selectedItemId = (int) $request->query('item_id', $items->first()?->id ?? 0);

        $bookedRanges = Borrowing::query()
            ->where('item_id', $selectedItemId)
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->orderBy('start_date')
            ->get(['start_date', 'end_date', 'status'])
            ->map(fn (Borrowing $b) => [
                'start' => $b->start_date->toDateString(),
                'end' => $b->end_date->toDateString(),
                'status' => $b->status,
            ]);

        return view('peminjaman.create', [
            'items' => $items,
            'selectedItemId' => $selectedItemId,
            'bookedRanges' => $bookedRanges,
            'startDate' => $request->query('start_date'),
            'endDate' => $request->query('end_date'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'purpose' => ['required', 'string', 'min:5', 'max:1000'],
            'photo_before' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $item = Item::query()->findOrFail($validated['item_id']);
        if (! $item->is_available) {
            return back()
                ->withInput()
                ->withErrors(['item_id' => 'Item sedang tidak tersedia untuk dipinjam.']);
        }

        $hasOverlap = Borrowing::query()
            ->where('item_id', $validated['item_id'])
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($hasOverlap) {
            return back()
                ->withInput()
                ->withErrors(['start_date' => 'Rentang tanggal bentrok dengan pengajuan aktif.']);
        }

        $photoPath = $request->file('photo_before')->store('borrowings/before', 'public');

        $borrowing = Borrowing::create([
            'code' => 'PJK-' . strtoupper(Str::random(6)),
            'user_id' => $request->user()->id,
            'item_id' => $validated['item_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'purpose' => trim($validated['purpose']),
            'photo_before' => $photoPath,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with('receipt_id', $borrowing->id)
            ->with('success', 'Pengajuan berhasil dikirim. Bukti Form Peminjaman otomatis ditampilkan.');
    }

    public function receipt(Request $request, Borrowing $borrowing): View
    {
        $user = $request->user();
        abort_unless($borrowing->user_id === $user->id || $user->role === 'admin', 403);

        $borrowing->load(['item', 'user']);

        return view('peminjaman.receipt', compact('borrowing'));
    }

    public function pdf(Request $request, Borrowing $borrowing): Response
    {
        $user = $request->user();
        abort_unless($borrowing->user_id === $user->id || $user->role === 'admin', 403);
        abort_unless($borrowing->status === 'Disetujui', 403, 'PDF hanya tersedia setelah disetujui admin.');

        $borrowing->load(['item', 'user']);

        return Pdf::loadView('peminjaman.pdf', compact('borrowing'))
            ->setPaper('a4', 'portrait')
            ->download("bukti-peminjaman-{$borrowing->code}.pdf");
    }
}
