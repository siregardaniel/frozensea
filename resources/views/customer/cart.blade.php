@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--fs-navy);">Keranjang Belanja</h1>
        <p class="text-muted mb-0">Harga mengikuti harga produk terkini. Tanpa ongkos kirim tambahan.</p>
    </div>
    <a href="{{ route('catalog.index') }}" class="btn btn-outline-ocean btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
    </a>
</div>

@if ($cart->items->isEmpty())
    <div class="fs-card p-5 text-center">
        <i class="bi bi-cart-x display-4 text-muted d-block mb-3"></i>
        <h2 class="h5 fw-bold mb-2" style="color: var(--fs-navy);">Keranjang Anda masih kosong</h2>
        <p class="text-muted mb-4">Yuk pilih seafood beku segar favorit Anda dari katalog FrozenSea.</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-ocean px-4">
            <i class="bi bi-grid me-2"></i>Jelajahi Katalog
        </a>
    </div>
@else
    @if ($hasBlockingIssue)
        <div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>Terdapat produk yang stoknya habis, tidak aktif, atau jumlahnya melebihi stok. Harap perbaiki atau hapus item bertanda merah sebelum melanjutkan checkout.</div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="fs-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table fs-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga Terkini</th>
                                <th class="text-center" style="width: 170px;">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-end" style="width: 60px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart->items as $item)
                                @php
                                    $product = $item->product;
                                    $issue = $item->issue_message;
                                    $isUnavailable = ! $product || $product->trashed() || $product->status !== 'Aktif' || $product->stock <= 0;
                                @endphp
                                <tr class="{{ $issue ? 'table-danger bg-opacity-25' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $product ? $product->image_url : asset('images/hero-seafood.jpg') }}"
                                                 alt="{{ $product?->name ?? 'Produk' }}"
                                                 class="rounded-3 object-fit-cover border flex-shrink-0"
                                                 style="width: 64px; height: 52px;">
                                            <div>
                                                @if ($product && ! $product->trashed() && $product->status === 'Aktif')
                                                    <a href="{{ route('products.show', $product) }}" class="fw-bold text-decoration-none" style="color: var(--fs-navy);">
                                                        {{ $product->name }}
                                                    </a>
                                                @else
                                                    <div class="fw-bold text-danger">{{ $product?->name ?? 'Produk tidak tersedia' }}</div>
                                                @endif

                                                @if ($product)
                                                    <div class="small text-muted">
                                                        {{ $product->formatted_weight }} / {{ $product->unit }} &middot; Stok: {{ $product->stock }}
                                                    </div>
                                                @endif

                                                @if ($issue)
                                                    <div class="small text-danger fw-semibold mt-1">
                                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $issue }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap fw-semibold">
                                        {{ $product ? $product->formatted_price : 'Rp 0' }}
                                    </td>
                                    <td class="text-center">
                                        @if (! $isUnavailable)
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="d-inline-flex align-items-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group input-group-sm" style="width: 112px;" data-qty-stepper>
                                                    <button type="button" class="btn btn-outline-secondary px-2" data-qty-dec>-</button>
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $product->stock }}"
                                                           class="form-control text-center px-1 fw-bold">
                                                    <button type="button" class="btn btn-outline-secondary px-2" data-qty-inc>+</button>
                                                </div>
                                                <button type="submit" class="btn btn-sm btn-outline-ocean px-2" title="Simpan jumlah">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge-soft badge-stock-out">Tidak tersedia</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap fw-bold" style="color: var(--fs-navy);">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('cart.destroy', $item) }}" method="POST" data-confirm="Hapus produk ini dari keranjang?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus item">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="fs-card p-4">
                <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Ringkasan Belanja</h2>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Jumlah Item</span>
                    <span class="fw-semibold">{{ $cart->items->sum('quantity') }} pcs</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Subtotal Produk</span>
                    <span class="fw-semibold">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-muted">Ongkos Kirim</span>
                    <span class="badge-soft badge-stock-ok">Tidak dikenakan</span>
                </div>
                <hr style="border-color: var(--fs-border);">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold" style="color: var(--fs-navy);">Total Pembayaran</span>
                    <span class="h5 fw-bold mb-0" style="color: var(--fs-teal);">
                        Rp {{ number_format($cart->total, 0, ',', '.') }}
                    </span>
                </div>

                @if ($hasBlockingIssue)
                    <button type="button" class="btn btn-secondary w-100 py-2 rounded-3" disabled>
                        Perbaiki Item Bermasalah Dahulu
                    </button>
                @else
                    <a href="{{ route('checkout.index') }}" class="btn btn-ocean w-100 py-2">
                        Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif
@endsection
