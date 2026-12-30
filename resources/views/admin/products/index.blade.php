@extends('layouts.admin')

@section('title', 'Kelola Produk & Stok')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Kelola katalog seafood, perbarui stok langsung, dan tandai produk unggulan')

@section('content')
<div class="fs-card p-3 mb-4">
    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-1">Cari</label>
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Nama produk...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1">Kategori</label>
            <select name="category" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ request('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small mb-1">Stok</label>
            <select name="stock" class="form-select form-select-sm">
                <option value="">Semua</option>
                <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Menipis (&le; 5)</option>
                <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Habis (0)</option>
            </select>
        </div>
        <div class="col-6 col-md-3 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-navy btn-sm px-3">Filter</button>
            <a href="{{ route('admin.products.create') }}" class="btn btn-ocean btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah
            </a>
        </div>
    </form>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table fs-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th>Stok Cepat</th>
                    <th>Status</th>
                    <th class="text-center">Unggulan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     class="rounded-3 object-fit-cover border flex-shrink-0"
                                     style="width: 56px; height: 44px;">
                                <div>
                                    <div class="fw-bold small" style="color: var(--fs-navy);">{{ $product->name }}</div>
                                    <div class="text-muted" style="font-size: 0.76rem;">
                                        {{ $product->formatted_weight }} / {{ $product->unit }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="small">{{ $product->category?->name ?? '-' }}</td>
                        <td class="text-end fw-semibold text-nowrap">{{ $product->formatted_price }}</td>
                        <td>
                            <form action="{{ route('admin.products.stock', $product) }}" method="POST" class="d-inline-flex align-items-center gap-1">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                                       class="form-control form-control-sm text-center fw-bold {{ $product->stock <= 0 ? 'border-danger text-danger' : ($product->stock <= 5 ? 'border-warning' : '') }}"
                                       style="width: 72px;">
                                <button type="submit" class="btn btn-sm btn-outline-ocean px-2" title="Simpan stok">
                                    <i class="bi bi-check2"></i>
                                </button>
                            </form>
                        </td>
                        <td>
                            @if ($product->status === 'Aktif')
                                <span class="badge-soft badge-stock-ok">Aktif</span>
                            @else
                                <span class="badge-soft badge-stock-out">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.products.featured', $product) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $product->is_featured ? 'btn-warning text-dark' : 'btn-light border text-muted' }} rounded-pill px-2 py-0"
                                        title="{{ $product->is_featured ? 'Hapus dari unggulan' : 'Tandai sebagai unggulan' }}">
                                    <i class="bi {{ $product->is_featured ? 'bi-star-fill' : 'bi-star' }}"></i>
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-ocean me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                                  data-confirm="Hapus produk '{{ $product->name }}'? Data pesanan lama tetap aman (soft delete).">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada produk ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $products->links() }}
</div>
@endsection
