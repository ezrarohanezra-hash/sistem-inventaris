@extends('layouts.app')

@section('title', 'Dashboard - Sistem Inventaris')

@section('content')
    <h4 class="fw-bold mb-4">Ringkasan Inventaris</h4>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Jenis Barang</div>
                    <h2 class="fw-bold mb-0">{{ $totalItems }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Unit Tersedia</div>
                    <h2 class="fw-bold text-success mb-0">{{ $totalStock }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Unit Sedang Dipinjam</div>
                    <h2 class="fw-bold text-warning mb-0">{{ $activeBorrowingsCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Peminjaman Aktif Terbaru</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Barang</th>
                        <th>Peminjam</th>
                        <th>Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBorrowings as $borrow)
                        <tr>
                            <td>{{ $borrow->item->name }}</td>
                            <td>{{ $borrow->borrower_name }}</td>
                            <td>{{ $borrow->quantity }} unit</td>
                            <td>{{ $borrow->borrow_date->format('d M Y') }}</td>
                            <td>{{ $borrow->due_date->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada barang yang sedang dipinjam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
