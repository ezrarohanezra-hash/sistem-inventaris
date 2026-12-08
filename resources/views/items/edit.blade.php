@extends('layouts.app')

@section('title', 'Edit Barang - Sistem Inventaris')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Edit Data Barang</div>
                <div class="card-body">
                    <form action="{{ route('items.update', $item) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label class="form-label">Kode Barang <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code', $item->code) }}"
                                    class="form-control @error('code') is-invalid @enderror" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-7">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror"
                                    required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $item->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Stok Tersedia <span class="text-danger">*</span></label>
                                <input type="number" name="stock" value="{{ old('stock', $item->stock) }}" min="0"
                                    class="form-control @error('stock') is-invalid @enderror" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kondisi <span class="text-danger">*</span></label>
                                <select name="condition" class="form-select" required>
                                    <option value="baik"
                                        {{ old('condition', $item->condition) === 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak_ringan"
                                        {{ old('condition', $item->condition) === 'rusak_ringan' ? 'selected' : '' }}>Rusak
                                        Ringan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Deskripsi / Kelengkapan</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description', $item->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui Barang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
