@extends('layouts.app')
@section('title', 'Data Produk')

@section('content')
    <div class="container-fluid px-0">

        {{-- HEADER --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Produk</h4>
                <p class="text-secondary mb-0 small">
                    Kelola katalog produk dan harga jual.
                </p>
            </div>

            <a href="{{ route('products.create') }}" class="btn btn-primary px-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk
            </a>
        </div>

        {{-- STATISTIK --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary small mb-2">Produk Ditampilkan</div>
                        <div class="fs-4 fw-bold">
                            {{ $products->total() }}
                        </div>
                        <div class="small text-secondary">Total data produk</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary small mb-2">Halaman</div>
                        <div class="fs-4 fw-bold">
                            {{ $products->currentPage() }}
                            <span class="fs-6 text-secondary fw-normal">
                                / {{ max(1, $products->lastPage()) }}
                            </span>
                        </div>
                        <div class="small text-secondary">Navigasi produk</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-secondary small mb-2">Rentang Data</div>
                        <div class="fs-5 fw-bold">
                            {{ $products->firstItem() ?? 0 }}
                            -
                            {{ $products->lastItem() ?? 0 }}
                        </div>
                        <div class="small text-secondary">Produk pada halaman ini</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL PRODUK --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body border-bottom">
                <div class="row g-3 align-items-center">

                    <div class="col-12 col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-secondary"></i>
                            </span>
                            <input type="text" id="searchProduct" class="form-control"
                                placeholder="Cari nama, kode, atau kategori...">
                        </div>
                    </div>

                    <div class="col-12 col-md-6 text-md-end">
                        <span class="small text-secondary">
                            <i class="bi bi-box-seam me-1"></i>
                            {{ $products->total() }} produk terdaftar
                        </span>
                    </div>

                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="productTable">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 60px;">No.</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Harga Jual</th>
                            <th>Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr class="product-row">

                                <td class="ps-4 text-secondary small">
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold product-name">
                                        {{ $product->name }}
                                    </div>
                                    <div class="small text-secondary product-code">
                                        {{ $product->code ?: 'Tanpa kode' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border fw-normal">
                                        {{ $product->category ?: 'Umum' }}
                                    </span>
                                </td>

                                <td class="text-secondary small">
                                    {{ strtoupper($product->unit ?? 'pcs') }}
                                </td>

                                <td>
                                    <span class="fw-semibold text-primary text-nowrap">
                                        Rp{{ number_format($product->selling_price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($product->is_active)
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('products.edit', $product) }}"
                                            class="btn btn-sm btn-outline-primary" title="Edit produk">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form method="POST" action="{{ route('products.destroy', $product) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus atau menonaktifkan produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                title="Hapus produk">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-box-seam fs-1 text-secondary"></i>
                                    <p class="text-secondary mt-2 mb-0">
                                        Belum ada produk.
                                    </p>
                                    <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary mt-3">
                                        Tambah Produk
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                        {{-- HASIL PENCARIAN KOSONG --}}
                        <tr id="emptySearch" class="d-none">
                            <td colspan="7" class="text-center py-4 text-secondary">
                                <i class="bi bi-search fs-4 d-block mb-2"></i>
                                Produk tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            {{-- FOOTER DAN PAGINATION --}}
            @if ($products->hasPages() || $products->total() > 0)
                <div class="card-body border-top">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                        <div class="small text-secondary">
                            Menampilkan
                            <strong>{{ $products->firstItem() ?? 0 }}</strong>
                            sampai
                            <strong>{{ $products->lastItem() ?? 0 }}</strong>
                            dari
                            <strong>{{ $products->total() }}</strong>
                            produk
                        </div>

                        <div class="product-pagination">
                            {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>

                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- STYLE --}}
    <style>
        #productTable {
            min-width: 850px;
        }

        #productTable thead th {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            padding-top: 15px;
            padding-bottom: 15px;
            white-space: nowrap;
        }

        #productTable tbody td {
            padding-top: 14px;
            padding-bottom: 14px;
        }

        #productTable tbody tr:last-child td {
            border-bottom: 0;
        }

        .product-name {
            color: #1e293b;
            font-size: 0.9rem;
        }

        .product-code {
            font-size: 0.75rem;
            margin-top: 3px;
        }

        /* PAGINATION */
        .product-pagination nav {
            display: flex;
            justify-content: center;
        }

        .product-pagination .pagination {
            margin: 0;
            gap: 4px;
            align-items: center;
        }

        .product-pagination .page-link {
            border: none;
            border-radius: 6px !important;
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            line-height: 1;
            color: #64748b;
            box-shadow: none;
        }

        .product-pagination .page-item.active .page-link {
            background-color: var(--bs-primary);
            color: #fff;
        }

        .product-pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background: transparent;
        }

        /* PANAH PREVIOUS DAN NEXT */
        .product-pagination .page-item:first-child .page-link,
        .product-pagination .page-item:last-child .page-link {
            width: 30px !important;
            min-width: 30px !important;
            height: 30px !important;
            padding: 0 !important;
            font-size: 12px !important;
            line-height: 1 !important;
            background-color: rgb(8, 241, 35)
        }

        .product-pagination .page-item:first-child .page-link span,
        .product-pagination .page-item:last-child .page-link span {
            font-size: 12px !important;
            line-height: 1 !important;
        }

        .product-pagination .page-link:focus {
            box-shadow: none;
        }

        @media (max-width: 576px) {
            .product-pagination {
                width: 100%;
            }

            .product-pagination nav {
                width: 100%;
            }

            .product-pagination .pagination {
                justify-content: center;
                gap: 2px;
            }
        }
    </style>

    {{-- PENCARIAN CLIENT-SIDE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchProduct');
            const rows = document.querySelectorAll('.product-row');
            const emptySearch = document.getElementById('emptySearch');

            if (!searchInput) return;

            searchInput.addEventListener('input', function() {
                const keyword = this.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const match = text.includes(keyword);

                    row.classList.toggle('d-none', !match);

                    if (match) visibleCount++;
                });

                emptySearch?.classList.toggle(
                    'd-none',
                    visibleCount !== 0 || keyword === ''
                );
            });
        });
    </script>
@endsection
