@extends('layouts.app')

@section('title', $product->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" class="text-decoration-none">Katalog</a></li>
        @if ($product->category)
            <li class="breadcrumb-item">
                <a href="{{ route('catalog.index', ['category' => $product->category->id]) }}" class="text-decoration-none">
                    {{ $product->category->name }}
                </a>
            </li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
    </ol>
</nav>

<div class="fs-card p-3 p-md-4 p-lg-5 mb-5">
    <div class="row g-4 g-lg-5 align-items-start">
        <div class="col-lg-6">
            <div class="rounded-4 overflow-hidden position-relative border" style="aspect-ratio: 4/3; border-color: var(--fs-border) !important;">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                @if ($product->is_featured)
                    <span class="fs-badge-featured"><i class="bi bi-star-fill text-warning me-1"></i>Produk Unggulan</span>
                @endif
                @if ($product->stock <= 0)
                    <div class="fs-badge-oos"><span class="fs-6">Stok Habis</span></div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge-soft badge-status-verify">{{ $product->category?->name ?? 'Seafood' }}</span>
                @if ($product->stock <= 0)
                    <span class="badge-soft badge-stock-out"><i class="bi bi-x-circle"></i>Stok Habis</span>
                @elseif ($product->stock <= 5)
                    <span class="badge-soft badge-stock-low"><i class="bi bi-exclamation-circle"></i>Stok Terbatas</span>
                @else
                    <span class="badge-soft badge-stock-ok"><i class="bi bi-check-circle"></i>Tersedia</span>
                @endif
            </div>

            <h1 class="h2 fw-bold mb-3" style="color: var(--fs-navy); letter-spacing: -0.02em;">{{ $product->name }}</h1>

            <div class="d-flex align-items-baseline gap-2 mb-4">
                <span class="display-6 fw-bold" style="color: var(--fs-teal); font-size: 2rem;">{{ $product->formatted_price }}</span>
                <span class="text-muted">/ {{ $product->unit }}</span>
            </div>

            <div class="row g-2 mb-4">
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background: var(--fs-ice);">
                        <div class="small text-muted mb-1"><i class="bi bi-box-seam me-1"></i>Berat / Satuan</div>
                        <div class="fw-bold" style="color: var(--fs-navy);">{{ $product->formatted_weight }} / {{ $product->unit }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background: var(--fs-ice);">
                        <div class="small text-muted mb-1"><i class="bi bi-layers me-1"></i>Sisa Stok</div>
                        <div class="fw-bold" style="color: {{ $product->stock > 0 ? 'var(--fs-navy)' : '#991B1B' }};">
                            {{ $product->stock }} {{ $product->unit }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h2 class="h6 fw-bold mb-2" style="color: var(--fs-navy);">Deskripsi Produk</h2>
                <p class="text-muted mb-0" style="line-height: 1.7;">{{ $product->description }}</p>
            </div>

            <hr class="my-4" style="border-color: var(--fs-border);">

            @auth
                @if (auth()->user()->isCustomer())
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST" class="d-flex flex-column gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div>
                                <label for="quantity" class="form-label">Jumlah Pembelian</label>
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <div class="input-group" style="width: 150px;" data-qty-stepper>
                                        <button type="button" class="btn btn-outline-secondary" data-qty-dec aria-label="Kurangi">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                               class="form-control text-center fw-bold" required>
                                        <button type="button" class="btn btn-outline-secondary" data-qty-inc aria-label="Tambah">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                    <span class="small text-muted">Maksimal {{ $product->stock }} {{ $product->unit }}</span>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-ocean px-4 py-2 flex-grow-1">
                                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                </button>
                                <button type="submit" name="go_to_cart" value="1" class="btn btn-navy px-4 py-2">
                                    Beli Langsung
                                </button>
                            </div>
                        </form>
                    @else
                        <button type="button" class="btn btn-secondary w-100 py-2 rounded-3" disabled>
                            <i class="bi bi-slash-circle me-2"></i>Stok Habis — Tidak Dapat Dibeli
                        </button>
                    @endif
                @else
                    <div class="alert alert-info border-0 rounded-3 small mb-0">
                        <i class="bi bi-info-circle me-1"></i>Anda sedang login sebagai <strong>Admin</strong>.
                        <a href="{{ route('admin.products.edit', $product) }}" class="fw-semibold">Edit produk ini di Panel Admin</a>.
                    </div>
                @endif
            @else
                @if ($product->stock > 0)
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('login') }}" class="btn btn-ocean w-100 py-2">
                            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                        </a>
                        <div class="small text-muted text-center">
                            <i class="bi bi-info-circle me-1"></i>Silakan masuk terlebih dahulu untuk menambahkan produk ke keranjang.
                        </div>
                    </div>
                @else
                    <button type="button" class="btn btn-secondary w-100 py-2 rounded-3" disabled>
                        <i class="bi bi-slash-circle me-2"></i>Stok Habis
                    </button>
                @endif
            @endauth
        </div>
    </div>
</div>

@if ($relatedProducts->isNotEmpty())
<section>
    <div class="fs-section-heading">
        <div>
            <h2 class="fs-section-title">Produk Serupa</h2>
            <p class="fs-section-sub">Pilihan lain dalam kategori {{ $product->category?->name }}.</p>
        </div>
    </div>
    <div class="row g-4">
        @foreach ($relatedProducts as $related)
            <div class="col-sm-6 col-lg-3">
                @include('layouts.partials.product-card', ['product' => $related])
            </div>
        @endforeach
    </div>
</section>
@endif
@endsection
