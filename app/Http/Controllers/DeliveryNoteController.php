<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class DeliveryNoteController extends Controller
{
    public function index()
    {
        $notes = DeliveryNote::with('order.store')
            ->latest()
            ->paginate(10);

        return view('delivery-notes.index', compact('notes'));
    }

    public function create(Order $order)
    {
        $order->load('store', 'items', 'deliveryNote');

        if ($order->deliveryNote) {
            return redirect()
                ->route('delivery-notes.show', $order->deliveryNote);
        }

        return view('delivery-notes.create', compact('order'));
    }

    public function store(Order $order)
    {
        $note = DB::transaction(function () use ($order) {
            $order = Order::with('items')
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($order->deliveryNote()->exists()) {
                abort(409, 'Nota pesanan ini sudah diterbitkan.');
            }

            if ($order->items->isEmpty()) {
                abort(422, 'Pesanan belum memiliki produk.');
            }

            return $order->deliveryNote()->create([
                'note_number' => 'SJ-' . now()->format('YmdHis')
                    . '-' . random_int(100, 999),
                'issued_at' => today(),
            ]);
        });

        return redirect()
            ->route('delivery-notes.show', $note)
            ->with('success', 'Nota berhasil diterbitkan.');
    }

    public function show(DeliveryNote $deliveryNote)
    {
        $deliveryNote->load('order.store', 'order.items');

        return view('delivery-notes.show', compact('deliveryNote'));
    }

    public function pdf(DeliveryNote $deliveryNote)
    {
        $deliveryNote->load('order.store', 'order.items');

        $pdf = Pdf::loadView(
            'delivery-notes.pdf',
            compact('deliveryNote')
        )->setPaper('a4', 'portrait');

        return $pdf->stream(
            $deliveryNote->note_number . '.pdf'
        );
    }
}
