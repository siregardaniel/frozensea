@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')
@section('page_subtitle', 'Kategori yang masih memiliki produk (termasuk arsip soft delete) tidak dapat dihapus')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
    <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" style="max-width: 280px;" placeholder="Cari kategori...">
        <button type="submit" class="btn btn-navy btn-sm px-3">Cari</button>
        @if ($search)
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-ocean">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table fs-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Produk Aktif/Nonaktif</th>
                    <th class="text-center">Termasuk Arsip</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="text-muted small">{{ $categories->firstItem() + $loop->index }}</td>
                        <td class="fw-bold" style="color: var(--fs-navy);">{{ $category->name }}</td>
                        <td class="small text-muted" style="max-width: 360px;">{{ $category->description ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge-soft badge-status-verify">{{ $category->products_count }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge-soft bg-light text-dark border">{{ $category->total_products_including_trashed_count }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-ocean me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            @if ($category->total_products_including_trashed_count > 0)
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3" disabled
                                        title="Tidak dapat dihapus karena masih memiliki produk">
                                    <i class="bi bi-lock"></i> Hapus
                                </button>
                            @else
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                      data-confirm="Hapus kategori '{{ $category->name }}'?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada kategori ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $categories->links() }}
</div>
@endsection
