@extends('layouts.admin')

@php $isEdit = $product->exists; @endphp

@section('title', $isEdit ? 'Edit Produk' : 'Tambah Produk')
@section('page_title', $isEdit ? 'Edit Produk' : 'Tambah Produk')
@section('page_subtitle', 'Gambar produk berupa JPG/PNG maksimal 2 MB')

@section('content')
<div class="fs-card p-4">
    <form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
          method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id', $product->category_id) === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi Produk <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="1" step="1"
                               class="form-control @error('price') is-invalid @enderror" placeholder="145000" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <label for="weight" class="form-label">Berat (gram) <span class="text-danger">*</span></label>
                        <input type="number" id="weight" name="weight" value="{{ old('weight', $product->weight) }}" min="1" step="1"
                               class="form-control @error('weight') is-invalid @enderror" placeholder="500" required>
                        @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
                        <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" list="unitOptions"
                               class="form-control @error('unit') is-invalid @enderror" placeholder="pack" required>
                        <datalist id="unitOptions">
                            @foreach ($units as $u)
                                <option value="{{ $u }}"></option>
                            @endforeach
                        </datalist>
                        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" step="1"
                               class="form-control @error('stock') is-invalid @enderror" required>
                        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Aktif" {{ old('status', $product->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ old('status', $product->status) === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-sm-6 col-md-4 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input type="checkbox" class="form-check-input" role="switch" id="is_featured" name="is_featured" value="1"
                                   {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold small" for="is_featured">Tandai Produk Unggulan</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <label for="image" class="form-label">Gambar Produk (JPG/PNG, maks. 2 MB)</label>
                <div class="fs-proof-frame mb-2">
                    @if ($isEdit && $product->image)
                        <img id="productImgPreview" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="mb-0" style="max-height: 220px;">
                        <div id="productImgPreviewPlaceholder" class="d-none"></div>
                    @else
                        <div id="productImgPreviewPlaceholder" class="py-5 text-muted small">
                            <i class="bi bi-image fs-1 d-block mb-2 opacity-50"></i>
                            Belum ada gambar dipilih
                        </div>
                        <img id="productImgPreview" src="#" alt="Pratinjau produk" class="d-none" style="max-height: 220px;">
                    @endif
                </div>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                       data-preview-target="productImgPreview"
                       class="form-control @error('image') is-invalid @enderror">
                <div id="productImgPreviewError" class="text-danger small mt-1"></div>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <hr class="my-4" style="border-color: var(--fs-border);">

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-ocean px-4">
                <i class="bi bi-check2 me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-light border rounded-3">Batal</a>
        </div>
    </form>
</div>
@endsection
