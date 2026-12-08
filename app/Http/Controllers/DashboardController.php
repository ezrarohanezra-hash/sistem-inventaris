<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalStock = Item::sum('stock');
        $activeBorrowingsCount = Borrowing::where('status', 'dipinjam')->sum('quantity');
        $recentBorrowings = Borrowing::with('item')
            ->where('status', 'dipinjam')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalItems',
            'totalStock',
            'activeBorrowingsCount',
            'recentBorrowings'
        ));
    }
}
