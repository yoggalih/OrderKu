@extends('layouts.app')
@section('title', 'Terbitkan Nota')

@section('content')
    <div class="mb-3">
        <a href="{{ route('orders.show', $order) }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali ke pesanan
        </a>
        <h4 class="fw-bold mt-2">Terbitkan Nota Pengiriman</h4>
    </div>

    <div class="card shadow-sm p-3 mb-3">
        <div class="fw-bold">{{ $order->store->name }}</div>
        <div class="text-secondary small">{{ $order->order_number }}</div>
        <hr>
        @foreach ($order->items as $item)
            <div class="d-flex justify-content-between py-2 border-bottom">
                <div>{{ $item->product_name }} × {{ $item->quantity }}</div>
                <strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
            </div>
        @endforeach
        <div class="d-flex justify-content-between pt-3">
            <strong>Total</strong>
            <strong class="text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="alert alert-warning">
        Setelah nota diterbitkan, data pesanan dan harga akan dikunci.
        Pastikan semua barang dan harga sudah benar.
    </div>

    <form method="POST" action="{{ route('delivery-notes.store', $order) }}">
        @csrf
        <button class="btn btn-primary w-100 py-3">
            Terbitkan Nota Sekarang
        </button>
    </form>
@endsection
