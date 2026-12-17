@extends('layouts.app')
@section('title', 'Edit Pesanan')

@section('content')
    <div class="mb-3">
        <a href="{{ route('orders.show', $order) }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h4 class="fw-bold mt-2 mb-1">Edit Pesanan</h4>
        <p class="text-secondary mb-0">
            Ubah informasi dan produk pesanan.
        </p>
    </div>

    <form method="POST" action="{{ route('orders.update', $order) }}" id="orderForm">
        @csrf
        @method('PUT')

        {{-- INFORMASI PESANAN --}}
        <div class="card shadow-sm p-3 mb-3">
            <h5 class="fw-bold mb-3">Informasi Pesanan</h5>

            <div class="mb-3">
                <label class="form-label">Toko *</label>
                <div class="input-group">
                    <select name="store_id" class="form-select" required>
                        <option value="">Pilih toko</option>

                        @foreach ($stores as $store)
                            <option value="{{ $store->id }}" @selected(old('store_id', $order->store_id) == $store->id)>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>

                    <a href="{{ route('stores.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                </div>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <label class="form-label">Tanggal *</label>
                    <input type="date" name="ordered_at" class="form-control"
                        value="{{ old('ordered_at', $order->ordered_at->format('Y-m-d')) }}" required>
                </div>

                <div class="col-6">
                    <label class="form-label">Sumber Pesanan</label>
                    <select name="source" class="form-select">
                        @foreach ([
            'visit' => 'Kunjungan',
            'whatsapp' => 'WhatsApp',
            'phone' => 'Telepon',
            'direct' => 'Langsung',
        ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('source', $order->source) == $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- INPUT PRODUK --}}
        <div class="card shadow-sm p-3 mb-3">
            <h5 class="fw-bold mb-1">Input Produk</h5>
            <small class="text-secondary">
                Pilih produk dan atur harga, jumlah, serta satuannya.
            </small>

            <div class="mt-3 mb-3">
                <label class="form-label">Pilih Produk *</label>
                <select id="productSelect" class="form-select">
                    <option value="">Pilih produk</option>

                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-name="{{ $product->name }}"
                            data-price="{{ $product->selling_price }}" data-unit="{{ $product->unit ?? 'pcs' }}">
                            {{ $product->name }} —
                            Rp{{ number_format($product->selling_price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row g-2">
                <div class="col-5">
                    <label class="form-label">Harga Jual (Rp) *</label>
                    <input type="number" id="productPrice" class="form-control" min="0" step="0.01">
                </div>

                <div class="col-3">
                    <label class="form-label">Jumlah *</label>
                    <input type="number" id="productQuantity" class="form-control" min="1" value="1">
                </div>

                <div class="col-4">
                    <label class="form-label">Satuan *</label>
                    <select id="productUnit" class="form-select">
                        <option value="pcs">pcs</option>
                        <option value="rtg">rtg</option>
                        <option value="krtn">krtn</option>
                    </select>
                </div>
            </div>

            <button type="button" id="addItem" class="btn btn-primary w-100 mt-3">
                <i class="bi bi-plus-lg"></i>
                Tambahkan ke Daftar
            </button>

            <button type="button" id="cancelEdit" class="btn btn-light w-100 mt-2 d-none">
                Batal Edit Produk
            </button>
        </div>

        {{-- DAFTAR PRODUK --}}
        <div class="card shadow-sm p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Produk</h5>
                    <small class="text-secondary" id="itemCount"></small>
                </div>

                <span class="badge bg-primary rounded-pill" id="itemBadge">0</span>
            </div>

            <div id="items"></div>

            <div class="border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Total Pesanan</span>
                <strong class="fs-4 text-primary" id="total">Rp0</strong>
            </div>
        </div>

        {{-- CATATAN --}}
        <div class="card shadow-sm p-3 mb-3">
            <label class="form-label fw-semibold">Catatan Pesanan</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan...">{{ old('notes', $order->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
            <i class="bi bi-check-circle"></i>
            Simpan Perubahan
        </button>
    </form>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('orderForm');

            const productSelect = document.getElementById('productSelect');
            const productPrice = document.getElementById('productPrice');
            const productQuantity = document.getElementById('productQuantity');
            const productUnit = document.getElementById('productUnit');

            const addButton = document.getElementById('addItem');
            const cancelButton = document.getElementById('cancelEdit');

            const container = document.getElementById('items');
            const totalElement = document.getElementById('total');

            const itemCount = document.getElementById('itemCount');
            const itemBadge = document.getElementById('itemBadge');

            const allowedUnits = ['pcs', 'rtg', 'krtn'];

            let items = [];
            let editingId = null;
            let nextId = 0;

            // DATA AWAL DARI PESANAN
            const initialItems =
                {{ Illuminate\Support\Js::from(
                    $order->items->map(function ($item) {
                            return [
                                'productId' => (string) $item->product_id,
                                'name' => $item->product_name,
                                'price' => (float) $item->selling_price,
                                'quantity' => (int) $item->quantity,
                                'unit' => $item->unit ?? 'pcs',
                            ];
                        })->values()->all(),
                ) }};

            const rupiah = value =>
                'Rp' + Number(value || 0).toLocaleString('id-ID');

            initialItems.forEach(item => {
                items.push({
                    id: nextId++,
                    ...item
                });
            });

            productSelect.addEventListener('change', () => {
                const option = productSelect.selectedOptions[0];
                const defaultUnit = option.dataset.unit;

                productPrice.value = option.dataset.price || '';
                productQuantity.value = 1;
                productUnit.value = allowedUnits.includes(defaultUnit) ? defaultUnit : 'pcs';
            });

            function resetInput() {
                productSelect.value = '';
                productPrice.value = '';
                productQuantity.value = 1;
                productUnit.value = 'pcs';
                editingId = null;

                addButton.innerHTML =
                    '<i class="bi bi-plus-lg"></i> Tambahkan ke Daftar';

                cancelButton.classList.add('d-none');
            }

            function saveItem() {
                const option = productSelect.selectedOptions[0];

                const productId = productSelect.value;
                const price = Number(productPrice.value);
                const quantity = Number(productQuantity.value);
                const unit = productUnit.value;

                if (!productId) {
                    alert('Silakan pilih produk.');
                    return;
                }

                if (productPrice.value === '' || !Number.isFinite(price) || price < 0) {
                    alert('Masukkan harga yang valid.');
                    return;
                }

                if (!Number.isInteger(quantity) || quantity < 1) {
                    alert('Jumlah minimal 1.');
                    return;
                }

                if (!allowedUnits.includes(unit)) {
                    alert('Pilih satuan yang valid (pcs, rtg, atau krtn).');
                    return;
                }

                const duplicate = items.find(item =>
                    item.productId === productId && item.unit === unit && item.id !== editingId
                );

                if (duplicate) {
                    alert('Produk dengan satuan tersebut sudah ada. Silakan edit produk tersebut.');
                    return;
                }

                if (editingId !== null) {
                    const item = items.find(item => item.id === editingId);

                    if (item) {
                        item.productId = productId;
                        item.name = option.dataset.name;
                        item.price = price;
                        item.quantity = quantity;
                        item.unit = unit;
                    }
                } else {
                    items.push({
                        id: nextId++,
                        productId,
                        name: option.dataset.name,
                        price,
                        quantity,
                        unit
                    });
                }

                resetInput();
                renderItems();
            }

            function editItem(id) {
                const item = items.find(item => item.id === id);
                if (!item) return;

                editingId = id;

                productSelect.value = item.productId;
                productPrice.value = item.price;
                productQuantity.value = item.quantity;
                productUnit.value = allowedUnits.includes(item.unit) ? item.unit : 'pcs';

                addButton.innerHTML =
                    '<i class="bi bi-check-lg"></i> Simpan Perubahan';

                cancelButton.classList.remove('d-none');

                productSelect.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }

            function removeItem(id) {
                if (!confirm('Hapus produk dari pesanan?')) return;

                items = items.filter(item => item.id !== id);

                if (editingId === id) resetInput();

                renderItems();
            }

            function escapeHTML(value) {
                return String(value).replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                })[char]);
            }

            function renderItems() {
                container.innerHTML = '';

                let total = 0;

                items.forEach((item, index) => {
                    const subtotal = item.price * item.quantity;
                    total += subtotal;

                    const row = document.createElement('div');
                    row.className = 'border rounded-3 p-3 mb-3';

                    row.innerHTML = `
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <small class="text-secondary">Produk ${index + 1}</small>
                        <div class="fw-bold">${escapeHTML(item.name)}</div>
                    </div>
                    <span class="badge bg-light text-dark">
                        ${item.quantity} ${escapeHTML(item.unit)}
                    </span>
                </div>

                <div class="d-flex justify-content-between small text-secondary">
                    <span>${rupiah(item.price)} × ${item.quantity} ${escapeHTML(item.unit)}</span>
                    <strong class="text-dark">${rupiah(subtotal)}</strong>
                </div>

                <div class="border-top mt-2 pt-2 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary edit-button">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger delete-button">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            `;

                    row.querySelector('.edit-button').addEventListener('click', () => editItem(item.id));
                    row.querySelector('.delete-button').addEventListener('click', () => removeItem(item.id));

                    row.insertAdjacentHTML('beforeend', `
                <input type="hidden" name="items[${index}][product_id]" value="${item.productId}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                <input type="hidden" name="items[${index}][unit]" value="${escapeHTML(item.unit)}">
                <input type="hidden" name="items[${index}][selling_price]" value="${item.price}">
            `);

                    container.appendChild(row);
                });

                if (items.length === 0) {
                    container.innerHTML = `
                <div class="text-center py-4 text-secondary">
                    <i class="bi bi-basket fs-1 d-block mb-2"></i>
                    Belum ada produk.
                </div>
            `;
                }

                totalElement.textContent = rupiah(total);
                itemCount.textContent = `${items.length} produk ditambahkan`;
                itemBadge.textContent = items.length;
            }

            addButton.addEventListener('click', saveItem);
            cancelButton.addEventListener('click', resetInput);

            form.addEventListener('submit', event => {
                if (items.length === 0) {
                    event.preventDefault();
                    alert('Pesanan harus memiliki minimal satu produk.');
                }
            });

            renderItems();
        })();
    </script>
@endpush
