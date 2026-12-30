@extends('layouts.admin')

@php $isEdit = $category->exists; @endphp

@section('title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')
@section('page_title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')
@section('page_subtitle', 'Lengkapi nama dan deskripsi kategori produk seafood')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="fs-card p-4">
            <form action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" novalidate>
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Ikan, Udang, Cumi" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Deskripsi singkat kategori produk...">{{ old('description', $category->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-ocean px-4">
                        <i class="bi bi-check2 me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light border rounded-3">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
