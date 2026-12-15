@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Selamat datang!</h4>
            <p class="text-secondary mb-0">Kelola pesanan tokomu dengan mudah.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Pesanan
        </a>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([['Toko', $storeCount, 'bi-shop', 'primary'], ['Produk aktif', $productCount, 'bi-box-seam', 'success'], ['Pesanan hari ini', $todayOrders, 'bi-receipt', 'warning']] as [$label, $value, $icon, $color])
            <div class="col-6 col-md-4">
                <div class="card shadow-sm p-3 h-100">
                    <i class="bi {{ $icon }} text-{{ $color }} fs-4"></i>
                    <div class="text-secondary small mt-2">{{ $label }}</div>
                    <div class="fs-3 fw-bold">{{ $value }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card shadow-sm p-3">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="fw-bold mb-0">Pesanan terbaru</h5>
            <a href="{{ route('orders.index') }}" class="text-decoration-none">Lihat semua</a>
        </div>

        @forelse($recentOrders as $order)
            <a href="{{ route('orders.show', $order) }}" class="text-decoration-none text-dark">
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <div class="fw-semibold">{{ $order->store->name }}</div>
                        <small class="text-secondary">{{ $order->order_number }}</small>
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
    </div>
@endsection
