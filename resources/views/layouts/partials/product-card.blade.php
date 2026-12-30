<div class="fs-product-card">
    <a href="{{ route('products.show', $product) }}" class="fs-product-thumb d-block text-decoration-none">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if ($product->is_featured)
            <span class="fs-badge-featured"><i class="bi bi-star-fill text-warning me-1"></i>Unggulan</span>
        @endif
        @if ($product->stock <= 0)
            <div class="fs-badge-oos"><span>Stok Habis</span></div>
        @endif
    </a>

    <div class="fs-product-body">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
            <span class="fs-product-cat">{{ $product->category?->name ?? 'Seafood' }}</span>
            @if ($product->stock <= 0)
                <span class="badge-soft badge-stock-out">Habis</span>
            @elseif ($product->stock <= 5)
                <span class="badge-soft badge-stock-low">Sisa {{ $product->stock }}</span>
            @else
                <span class="badge-soft badge-stock-ok">Tersedia</span>
            @endif
        </div>

        <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
            <h3 class="fs-product-title">{{ $product->name }}</h3>
        </a>

        <div class="fs-product-meta">
            <i class="bi bi-box-seam me-1"></i>{{ $product->formatted_weight }} / {{ $product->unit }}
            <span class="mx-1">&middot;</span>
            Stok: {{ $product->stock }}
        </div>

        <div class="mt-auto d-flex align-items-end justify-content-between gap-2 pt-2 border-top" style="border-color: var(--fs-border) !important;">
            <div>
                <div class="fs-product-price">{{ $product->formatted_price }}</div>
                <div class="fs-product-unit">per {{ $product->unit }}</div>
            </div>
            <a href="{{ route('products.show', $product) }}" class="btn btn-sm {{ $product->stock > 0 ? 'btn-ocean' : 'btn-outline-secondary' }}">
                Detail <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
