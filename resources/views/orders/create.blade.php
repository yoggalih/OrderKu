@extends('layouts.app')
@section('title', 'Buat Pesanan')

@section('content')
    <div class="mb-3">
        <a href="{{ route('orders.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h4 class="fw-bold mt-2">Buat Pesanan</h4>
        <p class="text-secondary mb-0">Pilih toko dan masukkan produk yang dipesan.</p>
    </div>

    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
        @csrf

        <div class="card shadow-sm p-3 mb-3">
            <div class="mb-3">
                <label class="form-label">Toko *</label>
                <div class="input-group">
                    <select name="store_id" id="storeSelect" class="form-select" required>
                        <option value="">Pilih toko</option>
                        @foreach ($stores as $store)
                            <option value="{{ $store->id }}" @selected(old('store_id') == $store->id)>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>
                    <a href="{{ route('stores.create') }}" class="btn btn-outline-primary" title="Tambah toko">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                </div>
                <small class="text-secondary">Toko baru dapat ditambahkan dan akan tersimpan untuk pesanan
                    berikutnya.</small>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <label class="form-label">Tanggal *</label>
                    <input type="date" name="ordered_at" class="form-control"
                        value="{{ old('ordered_at', today()->format('Y-m-d')) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Sumber pesanan</label>
                    <select name="source" class="form-select">
                        <option value="visit">Kunjungan</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="phone">Telepon</option>
                        <option value="direct" selected>Langsung</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card shadow-sm p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Produk</h5>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addItem">
                    <i class="bi bi-plus-lg"></i> Tambah produk
                </button>
            </div>

            <div id="items"></div>

            <div class="border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Total Pesanan</span>
                <strong class="fs-4 text-primary" id="total">Rp0</strong>
            </div>
        </div>

        <div class="card shadow-sm p-3 mb-3">
            <label class="form-label">Catatan pesanan</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
        </div>

        <button class="btn btn-primary w-100 py-3 fw-semibold">
            <i class="bi bi-check-circle"></i> Simpan Pesanan
        </button>
    </form>

    <template id="itemTemplate">
        <div class="item-row border rounded-3 p-3 mb-3">
            <div class="d-flex justify-content-between mb-2">
                <strong class="item-number">Produk</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remove-item">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="mb-2">
                <label class="form-label small">Pilih produk</label>
                <select class="form-select product-select" required>
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}">
                            {{ $product->name }} — Rp{{ number_format($product->selling_price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row g-2">
                <div class="col-5">
                    <label class="form-label small">Jumlah</label>
                    <input type="number" min="1" value="1" class="form-control quantity" required>
                </div>
                <div class="col-7">
                    <label class="form-label small">Harga jual (Rp)</label>
                    <input type="number" min="0" step="0.01" class="form-control price" required>
                </div>
            </div>
            <div class="text-end mt-2 small text-secondary">
                Subtotal: <strong class="subtotal text-dark">Rp0</strong>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        (() => {
            const container = document.getElementById('items');
            const template = document.getElementById('itemTemplate');
            const totalElement = document.getElementById('total');
            let index = 0;

            const rupiah = value => 'Rp' + Number(value || 0).toLocaleString('id-ID');

            function calculate() {
                let total = 0;

                container.querySelectorAll('.item-row').forEach(row => {
                    const quantity = Number(row.querySelector('.quantity').value || 0);
                    const price = Number(row.querySelector('.price').value || 0);
                    const subtotal = quantity * price;

                    row.querySelector('.subtotal').textContent = rupiah(subtotal);
                    total += subtotal;
                });

                totalElement.textContent = rupiah(total);
            }

            function addItem() {
                const fragment = template.content.cloneNode(true);
                const row = fragment.querySelector('.item-row');

                row.querySelector('.item-number').textContent = 'Produk ' + (index + 1);

                const select = row.querySelector('.product-select');
                const quantity = row.querySelector('.quantity');
                const price = row.querySelector('.price');

                select.name = `items[${index}][product_id]`;
                quantity.name = `items[${index}][quantity]`;
                price.name = `items[${index}][selling_price]`;

                select.addEventListener('change', () => {
                    const option = select.selectedOptions[0];
                    price.value = option.dataset.price || '';
                    calculate();
                });

                quantity.addEventListener('input', calculate);
                price.addEventListener('input', calculate);

                row.querySelector('.remove-item').addEventListener('click', () => {
                    row.remove();
                    calculate();
                });

                container.appendChild(fragment);
                index++;
                calculate();
            }

            document.getElementById('addItem').addEventListener('click', addItem);
            addItem();

            document.getElementById('orderForm').addEventListener('submit', event => {
                if (!container.querySelector('.item-row')) {
                    event.preventDefault();
                    alert('Tambahkan minimal satu produk.');
                }
            });
        })();
    </script>
@endpush
