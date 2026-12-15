<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('store', 'deliveryNote')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create', [
            'stores' => Store::orderBy('name')->get(),
            'products' => Product::where('is_active', true)
                ->orderBy('name')->get(),
            'visits' => Visit::latest()->take(100)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateOrder($request);

        $this->validateVisit($data);

        $order = DB::transaction(function () use ($data) {
            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('YmdHis')
                    . '-' . random_int(100, 999),
                'store_id' => $data['store_id'],
                'visit_id' => $data['visit_id'] ?? null,
                'source' => $data['source'],
                'ordered_at' => $data['ordered_at'],
                'notes' => $data['notes'] ?? null,
                'status' => 'new',
            ]);

            $this->syncItems($order, $data['items']);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil disimpan.');
    }

    public function show(Order $order)
    {
        $order->load('store', 'items', 'deliveryNote');

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        if ($order->isLocked()) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Pesanan sudah memiliki nota dan tidak dapat diedit.');
        }

        $order->load('items');

        return view('orders.edit', [
            'order' => $order,
            'stores' => Store::orderBy('name')->get(),
            'products' => Product::where('is_active', true)
                ->orderBy('name')->get(),
            'visits' => Visit::latest()->take(100)->get(),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        if ($order->isLocked()) {
            return redirect()
                ->route('orders.show', $order)
                ->with('error', 'Pesanan sudah memiliki nota dan tidak dapat diedit.');
        }

        $data = $this->validateOrder($request);

        $this->validateVisit($data);

        DB::transaction(function () use ($order, $data) {
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($order->isLocked()) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan sudah memiliki nota dan tidak dapat diedit.',
                ]);
            }

            $order->update([
                'store_id' => $data['store_id'],
                'visit_id' => $data['visit_id'] ?? null,
                'source' => $data['source'],
                'ordered_at' => $data['ordered_at'],
                'notes' => $data['notes'] ?? null,
            ]);

            $this->syncItems($order, $data['items']);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    private function validateOrder(Request $request)
    {
        return $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'visit_id' => ['nullable', 'exists:visits,id'],
            'source' => ['required', 'in:visit,whatsapp,phone,direct'],
            'ordered_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.selling_price' => ['required', 'numeric', 'min:0'],
        ]);
    }

    private function validateVisit(array $data)
    {
        if (!empty($data['visit_id'])) {
            $visit = Visit::findOrFail($data['visit_id']);

            if ($visit->store_id != $data['store_id']) {
                throw ValidationException::withMessages([
                    'visit_id' => 'Kunjungan tidak sesuai dengan toko yang dipilih.',
                ]);
            }
        }
    }

    private function syncItems(Order $order, array $items)
    {
        $order->items()->delete();

        $total = 0;

        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);

            if (!$product->is_active) {
                throw ValidationException::withMessages([
                    'items' => "Produk {$product->name} tidak aktif.",
                ]);
            }

            $subtotal = $item['quantity'] * $item['selling_price'];
            $total += $subtotal;

            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $item['quantity'],
                'selling_price' => $item['selling_price'],
                'subtotal' => $subtotal,
            ]);
        }

        $order->update(['total' => $total]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => [
                'required',
                'in:new,processing,ready,completed,cancelled'
            ],
        ]);

        if ($order->isLocked() && $data['status'] !== 'completed') {
            return back()->with(
                'error',
                'Pesanan sudah memiliki nota dan terkunci.'
            );
        }

        if (!$order->isLocked() && $data['status'] === 'completed') {
            return back()->with(
                'error',
                'Terbitkan nota terlebih dahulu sebelum menyelesaikan pesanan.'
            );
        }

        $order->update($data);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
