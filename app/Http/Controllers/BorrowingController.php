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
            ->whereIn('status', ['Menunggu', 'Disetujui', 'Diambil'])
            ->orderBy('start_date')
            ->get(['start_date', 'end_date', 'status'])
            ->map(fn (Borrowing $b) => [
                'start'  => $b->start_date->toDateString(),
                'end'    => $b->end_date->toDateString(),
                'status' => $b->status,
            ]);

        return view('peminjaman.create', [
            'items'          => $items,
            'selectedItemId' => $selectedItemId,
            'bookedRanges'   => $bookedRanges,
            'startDate'      => $request->query('start_date'),
            'endDate'        => $request->query('end_date'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'item_id'    => ['required', 'exists:items,id'],
                'start_date' => ['required', 'date'],
                'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
                'purpose'    => ['required', 'string', 'min:5', 'max:1000'],
            ],
            [
                'required'             => ':attribute wajib diisi.',
                'string'               => ':attribute harus berupa teks.',
                'date'                 => ':attribute harus berupa tanggal yang valid.',
                'after_or_equal'       => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
                'exists'               => ':attribute yang dipilih tidak valid.',
                'purpose.min'          => 'Tujuan peminjaman minimal :min 5 karakter.',
                'purpose.max'          => 'Tujuan peminjaman maksimal :max karakter.',
            ],
            [
                'item_id'    => 'Item alat / ruangan',
                'start_date' => 'Tanggal mulai',
                'end_date'   => 'Tanggal selesai',
                'purpose'    => 'Tujuan peminjaman',
            ]
        );

        $item = Item::query()->findOrFail($validated['item_id']);
        if (! $item->is_available) {
            return back()
                ->withInput()
                ->withErrors(['item_id' => 'Item sedang tidak tersedia untuk dipinjam.']);
        }

        $hasOverlap = Borrowing::query()
            ->where('item_id', $validated['item_id'])
            ->whereIn('status', ['Menunggu', 'Disetujui', 'Diambil'])
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($hasOverlap) {
            return back()
                ->withInput()
                ->withErrors(['start_date' => 'Rentang tanggal bentrok dengan pengajuan aktif.']);
        }

        $borrowing = Borrowing::create([
            'code'         => 'PJK-' . strtoupper(Str::random(6)),
            'user_id'      => $request->user()->id,
            'item_id'      => $validated['item_id'],
            'start_date'   => $validated['start_date'],
            'end_date'     => $validated['end_date'],
            'purpose'      => trim($validated['purpose']),
            'photo_before' => null, // Diunggah user setelah ACC saat tiba di lokasi
            'status'       => 'Menunggu',
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with('receipt_id', $borrowing->id)
            ->with('success', 'Pengajuan berhasil dikirim. Menunggu ACC serta lokasi & jam pengambilan dari admin.');
    }

    public function returnItem(Request $request, Borrowing $borrowing): RedirectResponse
    {
        abort_unless($borrowing->user_id === $request->user()->id, 403);

        if ($borrowing->status !== 'Diambil' || empty($borrowing->photo_before)) {
            return back()->with('error', 'Barang belum diserahkan atau foto kondisi awalnya belum diinput admin.');
        }

        $validated = $request->validate([
            'photo_after'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'return_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $photoPath = $request->file('photo_after')->store('borrowings/after', 'public');

        $borrowing->update([
            'photo_after'  => $photoPath,
            'return_notes' => $validated['return_notes'] ?? null,
            'returned_at'  => now(),
            'status'       => 'Menunggu Verifikasi Kembali',
        ]);

        return back()->with('success', 'Foto kondisi barang setelah dipakai berhasil dikirim. Menunggu konfirmasi admin.');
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
    abort_unless(
        in_array($borrowing->status, ['Disetujui', 'Diambil', 'Menunggu Verifikasi Kembali', 'Dikembalikan'], true),
        403,
        'PDF hanya tersedia setelah disetujui admin.'
    );

    $borrowing->load(['item', 'user']);

    return Pdf::setOption(['isRemoteEnabled' => true])
        ->loadView('peminjaman.pdf', compact('borrowing'))
        ->setPaper('a4', 'portrait')
        ->download("bukti-peminjaman-{$borrowing->code}.pdf");
}

    public function uploadPickupPhoto(Request $request, Borrowing $borrowing): RedirectResponse
    {
        abort_unless($borrowing->user_id === $request->user()->id, 403);

        if ($borrowing->status !== 'Disetujui') {
            return back()->with('error', 'Foto kondisi awal hanya bisa diunggah setelah pengajuan Disetujui.');
        }

        $validated = $request->validate([
            'photo_before' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($borrowing->photo_before) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($borrowing->photo_before);
        }

        $photoPath = $request->file('photo_before')->store('borrowings/before', 'public');

        $borrowing->update([
            'photo_before' => $photoPath,
            'picked_up_at' => now(),
            'status'       => 'Diambil',
        ]);

        return back()->with('success', 'Foto kondisi awal tersimpan. Barang resmi tercatat sedang Anda pakai.');
    }
}
