@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--fs-navy);">
            {{ $activeCategory ? 'Kategori: ' . $activeCategory->name : 'Katalog Produk' }}
        </h1>
        <p class="text-muted mb-0">
            {{ $activeCategory?->description ?? 'Jelajahi seluruh produk seafood beku berstatus Aktif yang tersedia di FrozenSea.' }}
        </p>
    </div>
    <span class="badge-soft badge-status-verify">
        <i class="bi bi-box-seam"></i>{{ $products->total() }} produk ditemukan
    </span>
</div>

{{-- Filter & Search Bar --}}
<div class="fs-card p-3 p-md-4 mb-4">
    <form action="{{ route('catalog.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label">Cari Produk</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px; border-color: var(--fs-border-strong);">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="q" name="q" value="{{ $search }}" class="form-control border-start-0"
                       style="border-radius: 0 10px 10px 0;" placeholder="Cari salmon, udang, cumi...">
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <label for="category" class="form-label">Kategori</label>
            <select id="category" name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }} ({{ $cat->products_count }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-6 col-md-2">
            <label for="sort" class="form-label">Urutkan</label>
            <select id="sort" name="sort" class="form-select">
                <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Terbaru</option>
                <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-ocean flex-grow-1">Terapkan</button>
            @if ($search || request('category') || $sort !== 'newest')
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary rounded-3" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>

    {{-- Quick Category Pills --}}
    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top" style="border-color: var(--fs-border) !important;">
        <a href="{{ route('catalog.index', array_filter(['q' => $search, 'sort' => $sort !== 'newest' ? $sort : null])) }}"
           class="btn btn-sm rounded-pill px-3 {{ ! request('category') ? 'btn-navy' : 'btn-light border' }}">
            Semua
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('catalog.index', array_filter(['category' => $cat->id, 'q' => $search, 'sort' => $sort !== 'newest' ? $sort : null])) }}"
               class="btn btn-sm rounded-pill px-3 {{ (string) request('category') === (string) $cat->id ? 'btn-navy' : 'btn-light border' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

@if ($products->isEmpty())
    <div class="fs-card p-5 text-center">
        <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
        <h2 class="h5 fw-bold" style="color: var(--fs-navy);">Produk tidak ditemukan</h2>
        <p class="text-muted mb-4">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-ocean">Lihat Semua Produk</a>
    </div>
@else
    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-sm-6 col-lg-4">
                @include('layouts.partials.product-card', ['product' => $product])
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
@endif
@endsection
