@extends('layouts.app')
@section('title', 'Data Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Data Produk</h4>
            <p class="text-secondary mb-0">Kelola produk dan harga jual.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
    </div>

    <div class="card shadow-sm p-3">
        @forelse($products as $product)
            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                <div>
                    <div class="fw-semibold">{{ $product->name }}</div>
                    <small class="text-secondary">
                        {{ $product->code ?: 'Tanpa kode' }} ·
                        {{ $product->category ?: 'Umum' }} ·
                        Satuan: <span class="text-uppercase fw-semibold">{{ $product->unit ?? 'pcs' }}</span>
                    </small>
                    <div class="fw-semibold text-primary mt-1">
                        Rp{{ number_format($product->selling_price, 0, ',', '.') }}
                        <span class="text-secondary fw-normal small">/ {{ strtoupper($product->unit ?? 'pcs') }}</span>
                    </div>
                    @if (!$product->is_active)
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                        onsubmit="return confirm('Hapus atau nonaktifkan produk ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-secondary mb-0">Belum ada produk.</p>
        @endforelse
        <div class="mt-3">{{ $products->links() }}</div>
    </div>
@endsection
