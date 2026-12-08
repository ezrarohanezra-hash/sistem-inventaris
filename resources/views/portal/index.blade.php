<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog & Peminjaman - Sistem Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('portal.index') }}">
                <i class="bi bi-box-seam me-1"></i> Portal Inventaris
            </a>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-white small me-2">Halo, {{ Auth::user()->name }}</span>
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="btn btn-warning btn-sm">Panel Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm text-primary fw-semibold">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @auth
            @if (Auth::user()->role === 'user')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white fw-semibold">
                        <i class="bi bi-clock-history me-1 text-primary"></i> Riwayat & Status Pengajuan Saya
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-center">Jumlah</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Batas Kembali</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($myBorrowings as $my)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $my->item->name }}</div>
                                            <div class="text-muted small">{{ $my->item->code }}</div>
                                        </td>
                                        <td class="text-center">{{ $my->quantity }} unit</td>
                                        <td>{{ $my->borrow_date->format('d/m/Y') }}</td>
                                        <td>{{ $my->due_date->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($my->status === 'pending')
                                                <span class="badge bg-secondary">Menunggu Persetujuan</span>
                                            @elseif ($my->status === 'dipinjam')
                                                <span class="badge bg-warning text-dark">Disetujui / Dipinjam</span>
                                            @elseif ($my->status === 'dikembalikan')
                                                <span class="badge bg-success">Dikembalikan</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">Anda belum pernah mengajukan peminjaman barang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endauth

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h4 class="fw-bold mb-0">Katalog Barang Inventaris</h4>
            <form action="{{ route('portal.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari barang...">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-dark btn-sm">Cari</button>
            </form>
        </div>

        <div class="row g-3">
            @forelse ($items as $item)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-light text-dark border">{{ $item->code }}</span>
                                <span class="badge bg-primary-subtle text-primary">{{ $item->category->name }}</span>
                            </div>
                            <h5 class="card-title fw-bold mb-1">{{ $item->name }}</h5>
                            <p class="card-text text-muted small flex-grow-1">{{ $item->description ?? 'Tidak ada deskripsi tambahan.' }}</p>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                                <div>
                                    @if ($item->stock > 0)
                                        <span class="badge bg-success">Tersedia: {{ $item->stock }} unit</span>
                                    @else
                                        <span class="badge bg-danger">Stok Habis</span>
                                    @endif
                                </div>

                                @if ($item->stock > 0)
                                    @auth
                                        @if (Auth::user()->role === 'user')
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#borrowModal{{ $item->id }}">
                                                Ajukan Pinjam
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login untuk Pinjam</a>
                                    @endauth
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light text-center py-4">Barang tidak ditemukan.</div>
                </div>
            @endforelse
        </div>

        {{-- Modal Pengajuan Peminjaman diletakkan di luar grid agar form valid --}}
        @auth
            @if (Auth::user()->role === 'user')
                @foreach ($items as $item)
                    @if ($item->stock > 0)
                        <div class="modal fade" id="borrowModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('portal.borrow') }}" method="POST" class="modal-content">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Ajukan Peminjaman: {{ $item->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nomor HP / WhatsApp / NIM <span class="text-danger">*</span></label>
                                            <input type="text" name="borrower_contact" class="form-control" placeholder="0812xxxx atau NIM" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Pinjam (Maks: {{ $item->stock }}) <span class="text-danger">*</span></label>
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $item->stock }}" class="form-control" required>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                                                <input type="date" name="borrow_date" value="{{ date('Y-m-d') }}" class="form-control" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">Rencana Kembali <span class="text-danger">*</span></label>
                                                <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+3 days')) }}" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Keperluan Peminjaman</label>
                                            <textarea name="notes" rows="2" class="form-control" placeholder="Contoh: Praktikum / Kegiatan organisasi"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        @endauth
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
