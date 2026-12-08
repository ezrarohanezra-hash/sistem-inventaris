@extends('layouts.app')

@section('title', 'Peminjaman Barang - Sistem Inventaris')

@section('content')
    <h4 class="fw-bold mb-4">Transaksi Peminjaman & Pengembalian</h4>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Catat Peminjaman Baru</div>
                <div class="card-body">
                    <form action="{{ route('borrowings.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                            <select name="item_id" class="form-select" required>
                                <option value="">-- Pilih Barang Tersedia --</option>
                                @foreach ($availableItems as $item)
                                    <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                        [{{ $item->code }}] {{ $item->name }} (Stok: {{ $item->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Peminjam <span class="text-danger">*</span></label>
                            <input type="text" name="borrower_name" value="{{ old('borrower_name') }}"
                                class="form-control" placeholder="Nama lengkap peminjam" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-7">
                                <label class="form-label">Kontak / NIM <span class="text-danger">*</span></label>
                                <input type="text" name="borrower_contact" value="{{ old('borrower_contact') }}"
                                    class="form-control" placeholder="0812xxxx / NIM" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1"
                                    class="form-control" required>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Tgl Pinjam <span class="text-danger">*</span></label>
                                <input type="date" name="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}"
                                    class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Batas Kembali <span class="text-danger">*</span></label>
                                <input type="date" name="due_date"
                                    value="{{ old('due_date', date('Y-m-d', strtotime('+3 days'))) }}" class="form-control"
                                    required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keperluan / Catatan</label>
                            <textarea name="notes" rows="2" class="form-control" placeholder="Opsional">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-up-right-square me-1"></i> Simpan Peminjaman
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body py-2">
                    <form action="{{ route('borrowings.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="form-control form-control-sm" placeholder="Cari nama peminjam atau barang...">
                        </div>
                        <div class="col-md-4">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">-- Semua Status --</option>
                                <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Sedang
                                    Dipinjam</option>
                                <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>
                                    Sudah Dikembalikan</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-1">
                            <button type="submit" class="btn btn-dark btn-sm w-100">Filter</button>
                            <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Riwayat & Peminjaman Aktif</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Barang</th>
                                <th>Peminjam</th>
                                <th class="text-center">Jml</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($borrowings as $borrow)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $borrow->item->name }}</div>
                                        <div class="text-muted small">{{ $borrow->item->code }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $borrow->borrower_name }}</div>
                                        <div class="text-muted small">{{ $borrow->borrower_contact }}</div>
                                    </td>
                                    <td class="text-center fw-semibold">{{ $borrow->quantity }}</td>
                                    <td class="small">
                                        <div>Pinjam: {{ $borrow->borrow_date->format('d/m/Y') }}</div>
                                        <div>Tempo: {{ $borrow->due_date->format('d/m/Y') }}</div>
                                        @if ($borrow->return_date)
                                            <div class="text-success">Kembali: {{ $borrow->return_date->format('d/m/Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($borrow->status === 'dipinjam')
                                            <span class="badge bg-warning text-dark">Dipinjam</span>
                                            @if ($borrow->due_date->lt(today()))
                                                <span class="badge bg-danger d-block mt-1">Terlambat</span>
                                            @endif
                                        @else
                                            <span class="badge bg-success">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($borrow->status === 'pending')
                                            <span class="badge bg-secondary">Menunggu Persetujuan</span>
                                        @elseif ($borrow->status === 'dipinjam')
                                            <span class="badge bg-warning text-dark">Dipinjam</span>
                                            @if ($borrow->due_date->lt(today()))
                                                <span class="badge bg-danger d-block mt-1">Terlambat</span>
                                            @endif
                                        @elseif ($borrow->status === 'dikembalikan')
                                            <span class="badge bg-success">Dikembalikan</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($borrow->status === 'pending')
                                            <div class="d-inline-flex gap-1">
                                                <form action="{{ route('borrowings.approve', $borrow) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-primary">Setujui</button>
                                                </form>
                                                <form action="{{ route('borrowings.reject', $borrow) }}" method="POST"
                                                    onsubmit="return confirm('Tolak pengajuan ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">Tolak</button>
                                                </form>
                                            </div>
                                        @elseif ($borrow->status === 'dipinjam')
                                            <form action="{{ route('borrowings.return', $borrow) }}" method="POST"
                                                onsubmit="return confirm('Konfirmasi pengembalian barang ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check2-circle me-1"></i> Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
