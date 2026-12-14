@extends('layouts.app')
@section('title', 'Data Toko')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Data Toko</h4>
            <p class="text-secondary mb-0">Kelola pelanggan toko.</p>
        </div>
        <a href="{{ route('stores.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
    </div>

    <div class="card shadow-sm p-3">
        @forelse($stores as $store)
            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                <div>
                    <div class="fw-semibold">{{ $store->name }}</div>
                    <small class="text-secondary">{{ $store->phone ?: 'Tidak ada nomor telepon' }}</small>
                    <div><small class="text-secondary">{{ $store->orders_count }} pesanan</small></div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('stores.edit', $store) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('stores.destroy', $store) }}"
                        onsubmit="return confirm('Hapus toko ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-secondary mb-0">Belum ada toko.</p>
        @endforelse
        <div class="mt-3">{{ $stores->links() }}</div>
    </div>
@endsection
