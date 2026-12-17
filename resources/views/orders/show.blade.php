@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
    {{-- HEADER --}}
    <div class="mb-3">
        <a href="{{ route('orders.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h4 class="fw-bold mt-2 mb-1">Detail Pesanan</h4>
        <p class="text-secondary mb-0">
            Periksa informasi dan kelola pesanan.
        </p>
    </div>

    {{-- INFORMASI PESANAN --}}
    <div class="card shadow-sm p-3 mb-3">
        <div class="mb-3">
            <small class="text-secondary">Nomor Pesanan</small>
            <div class="fw-bold fs-5">
                {{ $order->order_number }}
            </div>

            @if ($order->deliveryNote)
                <span class="badge bg-success mt-2">
                    <i class="bi bi-check-circle"></i>
                    Nota Sudah Diterbitkan
                </span>
            @else
                <span class="badge bg-warning text-dark mt-2">
                    <i class="bi bi-clock"></i>
                    Belum Diterbitkan
                </span>
            @endif
        </div>

        <hr>

        <div class="fw-semibold">
            {{ $order->store->name }}
        </div>

        <div class="text-secondary small">
            {{ $order->store->address }}
        </div>

        <div class="row mt-3 g-2">
            <div class="col-6">
                <small class="text-secondary">Tanggal Pesanan</small>
                <div class="fw-semibold">
                    {{ $order->ordered_at->format('d/m/Y') }}
                </div>
            </div>

            <div class="col-6">
                <small class="text-secondary">Sumber Pesanan</small>
                <div class="fw-semibold">
                    {{ ucfirst($order->source) }}
                </div>
            </div>
        </div>

        @if ($order->deliveryNote)
            <hr>

            <div>
                <small class="text-secondary">Nomor Nota</small>
                <div class="fw-semibold">
                    {{ $order->deliveryNote->note_number }}
                </div>
            </div>

            <div class="mt-2">
                <small class="text-secondary">Tanggal Penerbitan Nota</small>
                <div class="fw-semibold">
                    {{ $order->deliveryNote->issued_at->format('d/m/Y') }}
                </div>
            </div>
        @endif
    </div>

    {{-- DAFTAR PRODUK --}}
    <div class="card shadow-sm p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-bold mb-0">Daftar Produk</h5>

            <span class="badge bg-primary rounded-pill">
                {{ $order->items->count() }} Produk
            </span>
        </div>

        @forelse ($order->items as $item)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between gap-2">
                    <strong>
                        {{ $item->product_name }}
                    </strong>

                    <strong class="text-nowrap">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </strong>
                </div>

                <small class="text-secondary">
                    {{ $item->quantity }} {{ $item->unit ?? 'pcs' }} ×
                    Rp{{ number_format($item->selling_price, 0, ',', '.') }}
                </small>

            </div>
        @empty
            <div class="text-center text-secondary py-4">
                Belum ada produk dalam pesanan ini.
            </div>
        @endforelse

        {{-- TOTAL --}}
        <div class="d-flex justify-content-between align-items-center pt-3">
            <strong>Total Pesanan</strong>

            <strong class="fs-4 text-primary">
                Rp{{ number_format($order->total, 0, ',', '.') }}
            </strong>
        </div>

        {{-- CATATAN --}}
        @if ($order->notes)
            <div class="border-top mt-3 pt-3">
                <small class="text-secondary">Catatan Pesanan</small>
                <div>{{ $order->notes }}</div>
            </div>
        @endif
    </div>

    {{-- AKSI PESANAN --}}
    <div class="d-grid gap-2">

        {{-- EDIT PESANAN SELALU TERSEDIA --}}
        <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-primary py-3 fw-semibold">

            <i class="bi bi-pencil-square"></i>

            {{ $order->deliveryNote ? 'Edit Pesanan & Perbarui Nota' : 'Edit Pesanan' }}
        </a>

        {{-- NOTA BELUM DITERBITKAN --}}
        @if (!$order->deliveryNote)
            <form method="POST" action="{{ route('delivery-notes.store', $order) }}"
                onsubmit="return confirm('Terbitkan nota untuk pesanan ini?')">

                @csrf

                <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">

                    <i class="bi bi-file-earmark-text"></i>
                    Terbitkan Nota
                </button>
            </form>

            {{-- NOTA SUDAH DITERBITKAN --}}
        @else
            <a href="{{ route('delivery-notes.show', $order->deliveryNote) }}" class="btn btn-success py-3 fw-semibold">

                <i class="bi bi-printer"></i>
                Lihat / Cetak Ulang Nota
            </a>

            <small class="text-secondary text-center">
                Jika pesanan diedit, cetak ulang nota untuk mendapatkan
                informasi terbaru.
            </small>
        @endif

    </div>
@endsection
