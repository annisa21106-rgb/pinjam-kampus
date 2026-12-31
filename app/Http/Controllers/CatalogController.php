<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $category = $validated['category'] ?? null;
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;
        $search = $validated['search'] ?? null;

        $categories = Category::orderBy('name')->pluck('name');

        $items = Item::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        $bookedItemIds = [];
        if ($startDate && $endDate) {
            $bookedItemIds = Borrowing::query()
                ->whereIn('status', ['Menunggu', 'Disetujui'])
                ->whereDate('start_date', '<=', $endDate)
                ->whereDate('end_date', '>=', $startDate)
                ->pluck('item_id')
                ->unique()
                ->all();
        }

        $alternativesByItem = [];
        foreach ($items as $item) {
            $hasConflict = ! $item->is_available || in_array($item->id, $bookedItemIds, true);
            if ($hasConflict) {
                $alternativesByItem[$item->id] = Item::query()
                    ->where('id', '!=', $item->id)
                    ->where('category', $item->category)
                    ->where('is_available', true)
                    ->when(count($bookedItemIds) > 0, fn ($q) => $q->whereNotIn('id', $bookedItemIds))
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('katalog.index', [
            'items' => $items,
            'bookedItemIds' => $bookedItemIds,
            'alternativesByItem' => $alternativesByItem,
            'category' => $category,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'search' => $search,
            'categories' => $categories,
        ]);
    }
}
