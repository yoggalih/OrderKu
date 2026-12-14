<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::withCount('orders')->latest()->paginate(10);

        return view('stores.index', compact('stores'));
    }

    public function create()
    {
        return view('stores.form', ['store' => new Store()]);
    }

    public function store(Request $request)
    {
        Store::create($this->validated($request));

        return redirect()->route('stores.index')->with('success', 'Toko berhasil ditambahkan.');
    }

    public function edit(Store $store)
    {
        return view('stores.form', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        $store->update($this->validated($request));

        return redirect()->route('stores.index')->with('success', 'Data toko diperbarui.');
    }

    public function destroy(Store $store)
    {
        if ($store->orders()->exists()) {
            return back()->with('error', 'Toko memiliki riwayat pesanan dan tidak dapat dihapus.');
        }

        $store->delete();

        return back()->with('success', 'Toko berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
