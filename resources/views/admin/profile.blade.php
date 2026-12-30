@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page_title', 'Profil Admin')
@section('page_subtitle', 'Ubah nama tampilan dan password akun administrator')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="fs-card p-4">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Informasi Akun</h2>
            <form action="{{ route('admin.profile.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="email" class="form-label">Email Admin</label>
                    <input type="email" id="email" value="{{ $user->email }}" class="form-control bg-light" disabled>
                </div>
                <div class="mb-4">
                    <label for="name" class="form-label">Nama Admin <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-ocean px-4">
                    <i class="bi bi-check2 me-1"></i>Simpan Nama
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="fs-card p-4">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Ubah Password</h2>
            <form action="{{ route('admin.profile.password') }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="current_password" class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                    <input type="password" id="current_password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-navy px-4">
                    <i class="bi bi-key me-1"></i>Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
