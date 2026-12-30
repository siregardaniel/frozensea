@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- Hero Banner --}}
<section class="fs-hero mb-5">
    <img src="{{ asset('images/hero-seafood.jpg') }}" alt="Koleksi seafood beku premium FrozenSea" class="fs-hero-img">
    <div class="fs-hero-overlay"></div>
    <div class="fs-hero-content">
        <div class="fs-hero-kicker">Seafood Beku Legal &amp; Higienis</div>
        <h1 class="fs-hero-title">Hasil Laut Beku Terbaik, Terjaga Hingga Meja Makan.</h1>
        <p class="fs-hero-subtitle">
            Pilihan fillet salmon, udang windu, cumi bersih, kaki kepiting, hingga scallop beku berkualitas tinggi. Pesan online tanpa ongkos kirim tambahan — cukup bayar harga produk.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('catalog.index') }}" class="btn btn-ocean px-4 py-2">
                <i class="bi bi-grid me-2"></i>Jelajahi Katalog
            </a>
            @auth
                @if (auth()->user()->isCustomer())
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-light rounded-3 px-4 py-2 fw-semibold">
                        <i class="bi bi-cart3 me-2"></i>Keranjang Saya
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn btn-outline-light rounded-3 px-4 py-2 fw-semibold">
                    Daftar Gratis
                </a>
            @endauth
        </div>

        <div class="fs-hero-stats">
            <div class="fs-hero-stat">
                <strong>{{ $categories->count() }} Kategori</strong>
                <span>Pilihan laut lengkap</span>
            </div>
            <div class="fs-hero-stat">
                <strong>IQF Frozen</strong>
                <span>Kunci kesegaran alami</span>
            </div>
            <div class="fs-hero-stat">
                <strong>Tanpa Ongkir</strong>
                <span>Bayar sesuai harga barang</span>
            </div>
        </div>
    </div>
</section>

{{-- Feature Highlights --}}
<section class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="fs-feature-item h-100">
            <span class="fs-feature-icon"><i class="bi bi-snow2"></i></span>
            <div>
                <div class="fw-bold small mb-1" style="color: var(--fs-navy);">Rantai Dingin Terjaga</div>
                <div class="small text-muted">Setiap produk dibekukan cepat untuk mempertahankan tekstur, rasa, dan nutrisi.</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="fs-feature-item h-100">
            <span class="fs-feature-icon"><i class="bi bi-shield-check"></i></span>
            <div>
                <div class="fw-bold small mb-1" style="color: var(--fs-navy);">100% Legal &amp; Transparan</div>
                <div class="small text-muted">Stok dan harga tampil jelas secara real-time, lengkap dengan riwayat status pesanan.</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="fs-feature-item h-100">
            <span class="fs-feature-icon"><i class="bi bi-bank"></i></span>
            <div>
                <div class="fw-bold small mb-1" style="color: var(--fs-navy);">Simulasi Transfer Mudah</div>
                <div class="small text-muted">Pilih rekening bank tujuan, unggah bukti transfer, dan admin memverifikasi langsung.</div>
            </div>
        </div>
    </div>
</section>

{{-- Kategori Produk --}}
<section class="mb-5">
    <div class="fs-section-heading">
        <div>
            <h2 class="fs-section-title">Kategori Produk</h2>
            <p class="fs-section-sub">Temukan pilihan hasil laut beku sesuai kebutuhan masakan Anda.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-ocean btn-sm">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @php
        $categoryIcons = [
            'Ikan' => 'bi-water',
            'Udang' => 'bi-droplet-half',
            'Cumi' => 'bi-moisture',
            'Kepiting' => 'bi-tsunami',
            'Kerang' => 'bi-gem',
            'Seafood lainnya' => 'bi-box2-heart',
        ];
    @endphp

    <div class="row g-3">
        @foreach ($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('catalog.index', ['category' => $category->id]) }}" class="fs-cat-card">
                    <span class="fs-cat-icon">
                        <i class="bi {{ $categoryIcons[$category->name] ?? 'bi-water' }}"></i>
                    </span>
                    <div class="fs-cat-name">{{ $category->name }}</div>
                    <div class="fs-cat-count">{{ $category->products_count }} produk</div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- Produk Unggulan --}}
@if ($featuredProducts->isNotEmpty())
<section class="mb-5">
    <div class="fs-section-heading">
        <div>
            <h2 class="fs-section-title">Produk Unggulan</h2>
            <p class="fs-section-sub">Favorit pilihan FrozenSea yang ditandai langsung oleh admin.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-ocean btn-sm">
            Buka Katalog <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        @foreach ($featuredProducts as $product)
            <div class="col-sm-6 col-lg-4">
                @include('layouts.partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- Produk Terbaru --}}
<section class="mb-4">
    <div class="fs-section-heading">
        <div>
            <h2 class="fs-section-title">Produk Terbaru</h2>
            <p class="fs-section-sub">Stok terbaru yang siap dipesan dan diproses untuk Anda.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-ocean btn-sm">
            Semua Produk <i class="bi bi-grid ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        @foreach ($latestProducts as $product)
            <div class="col-sm-6 col-lg-3">
                @include('layouts.partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>
</section>
@endsection
