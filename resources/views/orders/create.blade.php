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

        {{-- INFORMASI PESANAN --}}
        <div class="card shadow-sm p-3 mb-3">
            <h5 class="fw-bold mb-3">Informasi Pesanan</h5>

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

                    <a href="{{ route('stores.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                </div>
                <small class="text-secondary">
                    Toko baru dapat ditambahkan dan disimpan untuk pesanan berikutnya.
                </small>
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

        {{-- INPUT PRODUK --}}
        <div class="card shadow-sm p-3 mb-3">
            <div class="mb-3">
                <h5 class="fw-bold mb-1">Input Produk</h5>
                <small class="text-secondary">
                    Pilih produk dan tentukan harga, jumlah, serta satuannya.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Produk *</label>
                <select id="productSelect" class="form-select">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-name="{{ $product->name }}"
                            data-price="{{ $product->selling_price }}" data-unit="{{ $product->unit ?? 'pcs' }}">
                            {{ $product->name }} — Rp{{ number_format($product->selling_price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row g-2">
                <div class="col-5">
                    <label class="form-label">Harga Jual (Rp) *</label>
                    <input type="number" id="productPrice" class="form-control" min="0" step="0.01"
                        placeholder="0">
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
                Batal Edit
            </button>
        </div>

        {{-- DAFTAR PRODUK --}}
        <div class="card shadow-sm p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Produk</h5>
                    <small class="text-secondary" id="itemCount">
                        Belum ada produk
                    </small>
                </div>
                <span class="badge bg-primary rounded-pill" id="itemBadge">0</span>
            </div>

            <div id="items">
                <div class="text-center py-4 text-secondary" id="emptyState">
                    <i class="bi bi-basket fs-1 d-block mb-2"></i>
                    <div>Belum ada produk ditambahkan.</div>
                </div>
            </div>

            <div class="border-top pt-3 mt-2">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Total Pesanan</span>
                    <strong class="fs-4 text-primary" id="total">Rp0</strong>
                </div>
            </div>
        </div>

        {{-- CATATAN --}}
        <div class="card shadow-sm p-3 mb-3">
            <label class="form-label fw-semibold">Catatan Pesanan</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
            <i class="bi bi-check-circle"></i>
            Simpan Pesanan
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
            const emptyState = document.getElementById('emptyState');

            const itemCount = document.getElementById('itemCount');
            const itemBadge = document.getElementById('itemBadge');

            const allowedUnits = ['pcs', 'rtg', 'krtn'];

            let items = [];
            let editingId = null;
            let nextId = 0;

            const rupiah = value =>
                'Rp' + Number(value || 0).toLocaleString('id-ID');

            // PILIH PRODUK
            productSelect.addEventListener('change', () => {
                const option = productSelect.selectedOptions[0];
                const defaultUnit = option.dataset.unit;

                productPrice.value = option.dataset.price || '';
                productQuantity.value = 1;
                productUnit.value = allowedUnits.includes(defaultUnit) ? defaultUnit : 'pcs';
            });

            // RESET FORM INPUT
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

            // TAMBAH / UPDATE PRODUK
            function saveItem() {
                const option = productSelect.selectedOptions[0];

                const productId = productSelect.value;
                const price = Number(productPrice.value);
                const quantity = Number(productQuantity.value);
                const unit = productUnit.value;

                if (!productId) {
                    alert('Silakan pilih produk terlebih dahulu.');
                    productSelect.focus();
                    return;
                }

                if (productPrice.value === '' || !Number.isFinite(price) || price < 0) {
                    alert('Masukkan harga jual yang valid.');
                    productPrice.focus();
                    return;
                }

                if (!Number.isInteger(quantity) || quantity < 1) {
                    alert('Jumlah minimal 1.');
                    productQuantity.focus();
                    return;
                }

                if (!allowedUnits.includes(unit)) {
                    alert('Pilih satuan yang valid (pcs, rtg, atau krtn).');
                    productUnit.focus();
                    return;
                }

                const existingItem = items.find(item =>
                    item.productId === productId && item.unit === unit && item.id !== editingId
                );

                if (existingItem) {
                    alert('Produk dengan satuan tersebut sudah ada dalam daftar. Silakan edit produk tersebut.');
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
                        productId: productId,
                        name: option.dataset.name,
                        price: price,
                        quantity: quantity,
                        unit: unit
                    });
                }

                resetInput();
                renderItems();
            }

            // EDIT PRODUK
            function editItem(id) {
                const item = items.find(item => item.id === id);

                if (!item) return;

                editingId = id;

                productSelect.value = item.productId;
                productPrice.value = item.price;
                productQuantity.value = item.quantity;
                productUnit.value = item.unit;

                addButton.innerHTML =
                    '<i class="bi bi-check-lg"></i> Simpan Perubahan';

                cancelButton.classList.remove('d-none');

                document.getElementById('productSelect').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }

            // HAPUS PRODUK
            function removeItem(id) {
                if (!confirm('Hapus produk ini dari daftar?')) return;

                items = items.filter(item => item.id !== id);

                if (editingId === id) {
                    resetInput();
                }

                renderItems();
            }

            // TAMPILKAN DAFTAR PRODUK
            function renderItems() {
                container.innerHTML = '';

                let total = 0;

                emptyState.classList.toggle('d-none', items.length > 0);

                items.forEach((item, index) => {
                    const subtotal = item.price * item.quantity;
                    total += subtotal;

                    const row = document.createElement('div');

                    row.className = 'border rounded-3 p-3 mb-3';

                    row.innerHTML = `
                <div class="d-flex justify-content-between align-items-start mb-2">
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
                    <button type="button"
                        class="btn btn-sm btn-outline-primary edit-button">
                        <i class="bi bi-pencil"></i> Edit
                    </button>

                    <button type="button"
                        class="btn btn-sm btn-outline-danger delete-button">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            `;

                    row.querySelector('.edit-button').addEventListener('click', () => {
                        editItem(item.id);
                    });

                    row.querySelector('.delete-button').addEventListener('click', () => {
                        removeItem(item.id);
                    });

                    // INPUT UNTUK BACKEND
                    row.insertAdjacentHTML('beforeend', `
                <input type="hidden"
                    name="items[${index}][product_id]"
                    value="${item.productId}">

                <input type="hidden"
                    name="items[${index}][quantity]"
                    value="${item.quantity}">

                <input type="hidden"
                    name="items[${index}][unit]"
                    value="${escapeHTML(item.unit)}">

                <input type="hidden"
                    name="items[${index}][selling_price]"
                    value="${item.price}">
            `);

                    container.appendChild(row);
                });

                totalElement.textContent = rupiah(total);
                itemCount.textContent = `${items.length} produk ditambahkan`;
                itemBadge.textContent = items.length;
            }

            // AMANKAN NAMA PRODUK
            function escapeHTML(value) {
                return String(value).replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                })[char]);
            }

            addButton.addEventListener('click', saveItem);

            cancelButton.addEventListener('click', resetInput);

            // VALIDASI SEBELUM SUBMIT
            form.addEventListener('submit', event => {
                if (items.length === 0) {
                    event.preventDefault();
                    alert('Tambahkan minimal satu produk.');
                }
            });

            renderItems();
        })();
    </script>
@endpush
