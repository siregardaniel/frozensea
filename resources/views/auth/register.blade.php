@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-10 col-xl-9">
        <div class="fs-auth-card row g-0">
            <div class="col-md-4 fs-auth-side d-none d-md-flex">
                <div>
                    <div class="small text-uppercase fw-bold mb-2" style="color: #7DD3FC; letter-spacing: 0.1em;">Registrasi</div>
                    <h2 class="h4 fw-bold mb-3">Gabung bersama FrozenSea.</h2>
                    <p class="small mb-0" style="color: rgba(226, 240, 248, 0.82); line-height: 1.65;">
                        Pendaftaran akun baru otomatis berperan sebagai <strong>Customer</strong>. Semua informasi pengiriman dapat disesuaikan kembali saat checkout atau di halaman profil.
                    </p>
                </div>
                <div class="small pt-4 border-top" style="border-color: rgba(255,255,255,0.18) !important; color: rgba(226, 240, 248, 0.78);">
                    <i class="bi bi-lock me-1"></i>Password disimpan aman dengan hashing.
                </div>
            </div>

            <div class="col-md-8 p-4 p-lg-5">
                <h1 class="h4 fw-bold mb-1" style="color: var(--fs-navy);">Buat Akun Customer</h1>
                <p class="text-muted small mb-4">Lengkapi seluruh data di bawah ini untuk mulai berbelanja.</p>

                <form action="{{ route('register.submit') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Contoh: Andi Wijaya" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="08xxxxxxxxxx" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="nama@email.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea id="address" name="address" rows="3"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota" required>{{ old('address') }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 8 karakter" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-ocean w-100 py-2 mt-4 mb-3">
                        <i class="bi bi-person-plus me-1"></i>Daftar Akun
                    </button>

                    <div class="text-center small text-muted">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--fs-teal);">Masuk di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
