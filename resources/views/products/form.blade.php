@extends('layouts.app')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="mb-3">
        <a href="{{ route('products.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h4 class="fw-bold mt-2">{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h4>
    </div>

    <div class="card shadow-sm p-3">
        <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nama produk *</label>
                <input name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kode produk</label>
                <input name="code" class="form-control" value="{{ old('code', $product->code) }}">
            </div>
            <div class="mb-3">
                <label for="unit" class="form-label">Satuan Barang</label>
                <select name="unit" id="unit" class="form-select @error('unit') is-invalid @enderror" required>
                    <option value="pcs" {{ old('unit', $product->unit ?? 'pcs') == 'pcs' ? 'selected' : '' }}>PCS (Pcs)
                    </option>
                    <option value="rtg" {{ old('unit', $product->unit ?? '') == 'rtg' ? 'selected' : '' }}>RTG (Renteng)
                    </option>
                    <option value="krtn" {{ old('unit', $product->unit ?? '') == 'krtn' ? 'selected' : '' }}>KRTN (Karton)
                    </option>
                </select>
                @error('unit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input name="category" class="form-control" value="{{ old('category', $product->category) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Harga jual (Rp) *</label>
                <input name="selling_price" type="number" min="0" step="0.01" class="form-control"
                    value="{{ old('selling_price', $product->selling_price ?? 0) }}" required>
            </div>
            @if ($product->exists)
                <div class="form-check mb-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active"
                        @checked(old('is_active', $product->is_active))>
                    <label for="active" class="form-check-label">Produk aktif</label>
                </div>
            @endif
            <button class="btn btn-primary w-100">Simpan Produk</button>
        </form>
    </div>
@endsection
