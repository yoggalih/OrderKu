<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2563eb">

    <title>@yield('title', 'OrderKu') - OrderKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            color: #1e293b;
        }

        .navbar {
            background: #fff;
        }

        .brand {
            color: #2563eb;
            font-weight: 800;
            font-size: 1.25rem;
        }

        .card {
            border: 0;
            border-radius: 16px;
        }

        .btn {
            border-radius: 10px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: .7rem .85rem;
        }

        .table th {
            color: #64748b;
            font-size: .85rem;
            font-weight: 600;
        }

        .content {
            max-width: 1100px;
            margin: auto;
        }

        .nav-link.active {
            color: #2563eb !important;
            font-weight: 700;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: #fff;
            border-top: 1px solid #e5e7eb;
        }

        .bottom-nav a {
            color: #64748b;
            text-decoration: none;
            font-size: .72rem;
        }

        .bottom-nav a.active {
            color: #2563eb;
            font-weight: 700;
        }

        .bottom-nav i {
            font-size: 1.25rem;
            display: block;
        }

        main {
            padding-bottom: 90px;
        }

        @media (min-width: 768px) {
            .bottom-nav {
                display: none;
            }

            main {
                padding-bottom: 30px;
            }
        }
    </style>
</head>

<body>
    @auth
        <nav class="navbar border-bottom sticky-top">
            <div class="container content">
                <a href="{{ route('dashboard') }}" class="navbar-brand brand">OrderKu</a>
                <div class="d-flex align-items-center gap-3">
                    <span class="small text-secondary d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger">Keluar</button>
                    </form>
                </div>
            </div>
        </nav>

        <div class="container content mt-3 d-none d-md-block">
            <div class="d-flex flex-wrap gap-3">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">Beranda</a>
                <a class="nav-link {{ request()->routeIs('stores.*') ? 'active' : '' }}"
                    href="{{ route('stores.index') }}">Toko</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                    href="{{ route('products.index') }}">Produk</a>
                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}"
                    href="{{ route('orders.index') }}">Pesanan</a>
                <a class="nav-link {{ request()->routeIs('delivery-notes.*') ? 'active' : '' }}"
                    href="{{ route('delivery-notes.index') }}">Nota</a>
            </div>
        </div>
    @endauth

    <main class="container content py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @auth
        <nav class="bottom-nav py-2">
            <div class="d-flex justify-content-around text-center">
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-house"></i>Beranda
                </a>
                <a class="{{ request()->routeIs('stores.*') ? 'active' : '' }}" href="{{ route('stores.index') }}">
                    <i class="bi bi-shop"></i>Toko
                </a>
                <a class="{{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                    <i class="bi bi-receipt"></i>Pesanan
                </a>
                <a class="{{ request()->routeIs('delivery-notes.*') ? 'active' : '' }}"
                    href="{{ route('delivery-notes.index') }}">
                    <i class="bi bi-file-earmark-text"></i>Nota
                </a>
            </div>
        </nav>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
