@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
    <div class="mb-3">
        <a href="{{ route('orders.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h4 class="fw-bold mt-2">Detail Pesanan</h4>
    </div>

    <div class="card shadow-sm p-3 mb-3">
        <div class="d-flex justify-content-between">
            <div>
                <small class="text-secondary">Nomor pesanan</small>
                <div class="fw-bold">{{ $order->order_number }}</div>
            </div>
            <span class="badge bg-primary align-self-start">{{ ucfirst($order->status) }}</span>
        </div>
        <hr>
        <div class="fw-semibold">{{ $order->store->name }}</div>
        <div class="text-secondary small">{{ $order->store->address }}</div>
        <div class="text-secondary small mt-2">Tanggal: {{ $order->ordered_at->format('d/m/Y') }}</div>
        <div class="text-secondary small">Sumber: {{ ucfirst($order->source) }}</div>
    </div>

    <div class="card shadow-sm p-3 mb-3">
        <h5 class="fw-bold">Produk dipesan</h5>
        @foreach ($order->items as $item)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between">
                    <strong>{{ $item->product_name }}</strong>
                    <strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                </div>
                <small class="text-secondary">
                    {{ $item->quantity }} × Rp{{ number_format($item->selling_price, 0, ',', '.') }}
                </small>
            </div>
        @endforeach
        <div class="d-flex justify-content-between pt-3">
            <strong>Total</strong>
            <strong class="fs-5 text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
        @if ($order->notes)
            <div class="mt-3 small text-secondary">Catatan: {{ $order->notes }}</div>
        @endif
    </div>

    @if (!$order->deliveryNote)
        <div class="card shadow-sm p-3 mb-3">
            <form method="POST" action="{{ route('orders.status', $order) }}">
                @csrf @method('PATCH')
                <label class="form-label">Status pesanan</label>
                <select name="status" class="form-select mb-3">
                    @foreach (['new' => 'Baru', 'processing' => 'Diproses', 'ready' => 'Siap Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                        <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-primary w-100">Perbarui Status</button>
            </form>
        </div>

        @if ($order->status === 'ready')
            <form method="POST" action="{{ route('delivery-notes.store', $order) }}"
                onsubmit="return confirm('Terbitkan nota pengiriman? Setelah diterbitkan, data pesanan akan dikunci.')">
                @csrf
                <button class="btn btn-primary w-100 py-3">
                    <i class="bi bi-file-earmark-pdf"></i> Terbitkan Nota Pengiriman
                </button>
            </form>
        @endif
    @else
        <a href="{{ route('delivery-notes.show', $order->deliveryNote) }}" class="btn btn-success w-100">
            <i class="bi bi-file-earmark-text"></i> Lihat Nota Pengiriman
        </a>
        <form method="POST" action="{{ route('orders.status', $order) }}" class="mb-2">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="completed">
            <button class="btn btn-success w-100">Tandai Sudah Dikirim</button>
        </form>
    @endif
@endsection
