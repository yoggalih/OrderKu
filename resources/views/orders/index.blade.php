@extends('layouts.app')
@section('title', 'Pesanan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Pesanan</h4>
            <p class="text-secondary mb-0">Riwayat pesanan semua toko.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Buat
        </a>
    </div>

    <div class="card shadow-sm p-3">
        @forelse($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="text-decoration-none text-dark">
                <div class="border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $order->store->name }}</div>
                        <small class="text-secondary">{{ $order->order_number }}</small>
                        <div class="mt-1">
                            <span
                                class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'primary') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-semibold">Rp{{ number_format($order->total, 0, ',', '.') }}</div>
                        <small class="text-secondary">{{ $order->ordered_at->format('d/m/Y') }}</small>
                    </div>
                </div>
            </a>
        @empty
            <p class="text-secondary mb-0">Belum ada pesanan.</p>
        @endforelse
        <div class="mt-3">{{ $orders->links() }}</div>
    </div>
@endsection
