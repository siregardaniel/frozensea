<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — FrozenSea Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frozensea.css') }}">
    @stack('styles')
</head>
<body>
<div class="fs-admin-shell">
    <div id="sidebarBackdrop" class="fs-sidebar-backdrop"></div>

    <aside id="adminSidebar" class="fs-sidebar">
        <div class="fs-sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                <span class="fs-brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 15c2.2-2.2 4.4-2.2 6.6 0s4.4 2.2 6.6 0 4.4-2.2 6.6 0"/>
                        <path d="M12 3v8"/>
                        <path d="m8.5 6.5 3.5-3.5 3.5 3.5"/>
                        <path d="M7.5 10.5 12 8l4.5 2.5"/>
                    </svg>
                </span>
                <div>
                    <div class="fw-bold lh-1">FrozenSea</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Panel Administrator</small>
                </div>
            </a>
        </div>

        <nav class="fs-sidebar-nav">
            <div class="fs-sidebar-label">Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="fs-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span><i class="bi bi-speedometer2 me-2"></i>Dashboard</span>
            </a>

            <div class="fs-sidebar-label mt-2">Katalog</div>
            <a href="{{ route('admin.categories.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span><i class="bi bi-tags me-2"></i>Kategori</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span><i class="bi bi-box-seam me-2"></i>Produk &amp; Stok</span>
            </a>

            <div class="fs-sidebar-label mt-2">Transaksi</div>
            <a href="{{ route('admin.orders.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span><i class="bi bi-receipt me-2"></i>Pesanan</span>
                @if ($sidebarPendingVerifyCount > 0)
                    <span class="badge rounded-pill bg-warning text-dark">{{ $sidebarPendingVerifyCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.customers.index') }}" class="fs-sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <span><i class="bi bi-people me-2"></i>Customer</span>
            </a>

            <div class="fs-sidebar-label mt-2">Akun</div>
            <a href="{{ route('admin.profile.edit') }}" class="fs-sidebar-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <span><i class="bi bi-person-gear me-2"></i>Profil Admin</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="fs-sidebar-link">
                <span><i class="bi bi-box-arrow-up-right me-2"></i>Lihat Toko</span>
            </a>
        </nav>

        <div class="p-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="fs-admin-content">
        <header class="fs-admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" id="sidebarToggle" class="btn btn-light border d-lg-none rounded-3" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 fw-bold mb-0" style="color: var(--fs-navy);">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <div class="small text-muted">@yield('page_subtitle')</div>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="d-none d-sm-block text-end">
                    <div class="fw-semibold small" style="color: var(--fs-navy);">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.72rem;">Administrator</div>
                </div>
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white"
                      style="width: 38px; height: 38px; background: var(--fs-navy);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>
        </header>

        <main class="p-3 p-lg-4 flex-grow-1">
            @include('layouts.partials.flash')
            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/frozensea.js') }}"></script>
@stack('scripts')
</body>
</html>
