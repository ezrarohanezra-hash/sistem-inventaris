<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['item', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('borrower_name', 'like', "%{$search}%")
                    ->orWhereHas('item', fn($itemQuery) => $itemQuery->where('name', 'like', "%{$search}%"));
            });
        }

        $borrowings = $query->get();
        $availableItems = Item::where('stock', '>', 0)->orderBy('name')->get();

        return view('borrowings.index', compact('borrowings', 'availableItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_contact' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
            'notes' => 'nullable|string',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($validated['quantity'] > $item->stock) {
            return back()
                ->withInput()
                ->with('error', "Stok tidak mencukupi! Sisa stok {$item->name} saat ini: {$item->stock} unit.");
        }

        DB::transaction(function () use ($validated, $item) {
            Borrowing::create([
                'item_id' => $item->id,
                'user_id' => Auth::id(),
                'borrower_name' => $validated['borrower_name'],
                'borrower_contact' => $validated['borrower_contact'],
                'quantity' => $validated['quantity'],
                'borrow_date' => $validated['borrow_date'],
                'due_date' => $validated['due_date'],
                'status' => 'dipinjam',
                'notes' => $validated['notes'] ?? null,
            ]);

            $item->decrement('stock', $validated['quantity']);
        });

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat dan stok barang otomatis berkurang.');
    }

    public function returnItem(Borrowing $borrowing)
    {
        if ($borrowing->status === 'dikembalikan') {
            return back()->with('error', 'Barang pada transaksi ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'status' => 'dikembalikan',
                'return_date' => now()->toDateString(),
            ]);

            $borrowing->item->increment('stock', $borrowing->quantity);
        });

        return redirect()->route('borrowings.index')->with('success', 'Barang telah dikembalikan dan stok berhasil ditambahkan kembali.');
    }
    public function approve(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        $item = $borrowing->item;

        if ($borrowing->quantity > $item->stock) {
            return back()->with('error', "Gagal menyetujui: stok {$item->name} tidak mencukupi ({$item->stock} unit).");
        }

        DB::transaction(function () use ($borrowing, $item) {
            $borrowing->update(['status' => 'dipinjam']);
            $item->decrement('stock', $borrowing->quantity);
        });

        return back()->with('success', 'Pengajuan peminjaman disetujui dan stok otomatis dikurangi.');
    }

    public function reject(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        $borrowing->update(['status' => 'ditolak']);

        return back()->with('success', 'Pengajuan peminjaman telah ditolak.');
    }
}
