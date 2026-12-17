@extends('layouts.app')
@section('title', 'Detail Nota')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Nota Pengiriman</h4>
            <p class="text-secondary mb-0">{{ $deliveryNote->note_number }}</p>
        </div>
        <a href="{{ route('delivery-notes.pdf', $deliveryNote) }}" class="btn btn-primary" target="_blank">
            <i class="bi bi-file-pdf"></i> PDF
        </a>
    </div>

    <div class="card shadow-sm p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold">NOTA PENGIRIMAN</h4>
            <div class="text-secondary">{{ $deliveryNote->note_number }}</div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <small class="text-secondary">Kepada</small>
                <div class="fw-bold">{{ $deliveryNote->order->store->name }}</div>
                <small>{{ $deliveryNote->order->store->address }}</small>
            </div>
            <div class="col-6 text-end">
                <small class="text-secondary">Tanggal</small>
                <div class="fw-semibold">{{ $deliveryNote->issued_at->format('d/m/Y') }}</div>
                <small>{{ $deliveryNote->order->order_number }}</small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($deliveryNote->order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }} {{ $item->unit ?? 'pcs' }}</td>
                            <td class="text-end">{{ number_format($item->selling_price, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-end border-top pt-3">
            <span class="text-secondary">Total pesanan</span>
            <h4 class="fw-bold text-primary">
                Rp{{ number_format($deliveryNote->order->total, 0, ',', '.') }}
            </h4>
        </div>

        <div class="row text-center mt-5">
            <div class="col-6">
                <p>Penerima,</p>
                <br><br>
                <p>(........................)</p>
            </div>
            <div class="col-6">
                <p>Pengirim,</p>
                <br><br>
                <p>(........................)</p>
            </div>
        </div>
    </div>
@endsection
