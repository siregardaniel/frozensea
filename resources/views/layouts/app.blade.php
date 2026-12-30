<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FrozenSea — E-Commerce makhluk laut beku (frozen seafood) segar, higienis, dan legal diperjualbelikan.">
    <title>@yield('title', 'FrozenSea') — Seafood Beku Segar Pilihan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frozensea.css') }}">
    @stack('styles')
</head>
<body class="fs-page-wrap">
    <nav class="navbar navbar-expand-lg sticky-top fs-navbar">
        <div class="container">
            <a class="fs-brand" href="{{ route('home') }}">
                <span class="fs-brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 15c2.2-2.2 4.4-2.2 6.6 0s4.4 2.2 6.6 0 4.4-2.2 6.6 0"/>
                        <path d="M12 3v8"/>
                        <path d="m8.5 6.5 3.5-3.5 3.5 3.5"/>
                        <path d="M7.5 10.5 12 8l4.5 2.5"/>
                    </svg>
                </span>
                <span>FrozenSea</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link fs-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-nav-link {{ request()->routeIs('catalog.*') || request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('catalog.index') }}">
                            Katalog Produk
                        </a>
                    </li>
                    @auth
                        @if (auth()->user()->isCustomer())
                            <li class="nav-item">
                                <a class="nav-link fs-nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                                    Pesanan Saya
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @auth
                        @if (auth()->user()->isCustomer())
                            <a href="{{ route('cart.index') }}" class="fs-cart-btn" id="navCartLink">
                                <i class="bi bi-cart3"></i>
                                <span>Keranjang</span>
                                @if ($navCartCount > 0)
                                    <span class="fs-cart-badge">{{ $navCartCount }}</span>
                                @endif
                            </a>
                            <div class="dropdown">
                                <button class="btn btn-light border rounded-3 dropdown-toggle d-flex align-items-center gap-2 fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle text-info-emphasis"></i>
                                    <span class="d-inline-block text-truncate" style="max-width: 130px;">{{ auth()->user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                            <i class="bi bi-person me-2 text-muted"></i>Profil Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('orders.index') }}">
                                            <i class="bi bi-bag-check me-2 text-muted"></i>Riwayat Pesanan
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item py-2 text-danger">
                                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-navy btn-sm">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard Admin
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3">Keluar</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-ocean btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-ocean btn-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="fs-main py-4">
        <div class="container">
            @include('layouts.partials.flash')
            @yield('content')
        </div>
    </main>

    <footer class="fs-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="fs-brand-mark" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 15c2.2-2.2 4.4-2.2 6.6 0s4.4 2.2 6.6 0 4.4-2.2 6.6 0"/>
                                <path d="M12 3v8"/>
                                <path d="m8.5 6.5 3.5-3.5 3.5 3.5"/>
                                <path d="M7.5 10.5 12 8l4.5 2.5"/>
                            </svg>
                        </span>
                        <span class="fs-5 fw-bold text-white">FrozenSea</span>
                    </div>
                    <p class="small mb-0" style="max-width: 380px;">
                        Platform e-commerce makhluk laut beku (frozen seafood) pilihan yang legal diperjualbelikan, dibekukan higienis untuk menjaga cita rasa dan nutrisi laut.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6>Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}">Katalog Produk</a></li>
                        @guest
                            <li><a href="{{ route('login') }}">Masuk Customer</a></li>
                            <li><a href="{{ route('register') }}">Daftar Akun</a></li>
                        @else
                            @if (auth()->user()->isCustomer())
                                <li><a href="{{ route('cart.index') }}">Keranjang</a></li>
                                <li><a href="{{ route('orders.index') }}">Riwayat Pesanan</a></li>
                            @endif
                        @endguest
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6>Informasi Simulasi</h6>
                    <p class="small mb-2">
                        Seluruh pembayaran pada FrozenSea menggunakan <strong>simulasi transfer bank</strong> tanpa ongkos kirim tambahan (total pembayaran hanya harga barang).
                    </p>
                    <a href="{{ route('admin.login') }}" class="small text-info-emphasis" style="color: #7DD3FC !important;">
                        <i class="bi bi-shield-lock me-1"></i>Akses Panel Admin
                    </a>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.12);">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
                <span>&copy; {{ date('Y') }} FrozenSea. Proyek pembelajaran e-commerce Laravel 10 &amp; MySQL.</span>
                <span>PRD Versi 1.1</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/frozensea.js') }}"></script>
    @stack('scripts')
</body>
</html>
