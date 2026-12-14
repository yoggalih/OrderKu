@extends('layouts.app')
@section('title', 'Nota Pengiriman')

@section('content')
    <h4 class="fw-bold mb-1">Nota Pengiriman</h4>
    <p class="text-secondary mb-3">Riwayat nota yang sudah diterbitkan.</p>

    <div class="card shadow-sm p-3">
        @forelse($notes as $note)
            <a href="{{ route('delivery-notes.show', $note) }}" class="text-decoration-none text-dark">
                <div class="border-bottom py-3 d-flex justify-content-between">
                    <div>
                        <div class="fw-semibold">{{ $note->order->store->name }}</div>
                        <small class="text-secondary">{{ $note->note_number }}</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-semibold">Rp{{ number_format($note->order->total, 0, ',', '.') }}</div>
                        <small class="text-secondary">{{ $note->issued_at->format('d/m/Y') }}</small>
                    </div>
                </div>
            </a>
        @empty
            <p class="text-secondary mb-0">Belum ada nota diterbitkan.</p>
        @endforelse
        <div class="mt-3">{{ $notes->links() }}</div>
    </div>
@endsection
