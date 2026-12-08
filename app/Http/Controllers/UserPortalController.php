<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPortalController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category')->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->get();
        $categories = Category::orderBy('name')->get();

        $myBorrowings = Auth::check()
            ? Borrowing::with('item')->where('user_id', Auth::id())->latest()->get()
            : collect();

        return view('portal.index', compact('items', 'categories', 'myBorrowings'));
    }

    public function requestBorrow(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'borrower_contact' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'borrow_date' => 'required|date|after_or_equal:today',
            'due_date' => 'required|date|after_or_equal:borrow_date',
            'notes' => 'nullable|string',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($validated['quantity'] > $item->stock) {
            return back()->with('error', "Jumlah pinjam melebihi stok tersedia ({$item->stock} unit).");
        }

        Borrowing::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'borrower_name' => Auth::user()->name,
            'borrower_contact' => $validated['borrower_contact'],
            'quantity' => $validated['quantity'],
            'borrow_date' => $validated['borrow_date'],
            'due_date' => $validated['due_date'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('portal.index')->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin.');
    }
}
