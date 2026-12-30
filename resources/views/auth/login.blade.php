@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-lg-9 col-xl-8">
        <div class="fs-auth-card row g-0">
            <div class="col-md-5 fs-auth-side d-none d-md-flex">
                <div>
                    <div class="small text-uppercase fw-bold mb-2" style="color: #7DD3FC; letter-spacing: 0.1em;">FrozenSea</div>
                    <h2 class="h4 fw-bold mb-3">Kesegaran laut beku langsung ke dapur Anda.</h2>
                    <p class="small mb-0" style="color: rgba(226, 240, 248, 0.82); line-height: 1.65;">
                        Masuk untuk mengelola keranjang belanja, menyelesaikan checkout, mengunggah bukti pembayaran, dan memantau status pesanan secara praktis.
                    </p>
                </div>
                <div class="small pt-4 border-top" style="border-color: rgba(255,255,255,0.18) !important; color: rgba(226, 240, 248, 0.78);">
                    <i class="bi bi-shield-check me-1"></i>Katalog dapat dilihat bebas tanpa login.
                </div>
            </div>

            <div class="col-md-7 p-4 p-lg-5">
                <h1 class="h4 fw-bold mb-1" style="color: var(--fs-navy);">Masuk ke Akun</h1>
                <p class="text-muted small mb-4">Gunakan email dan password terdaftar untuk masuk.</p>

                <form action="{{ route('login.submit') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>
                        <a href="{{ route('admin.login') }}" class="small text-decoration-none" style="color: var(--fs-teal);">Login Admin?</a>
                    </div>

                    <button type="submit" class="btn btn-ocean w-100 py-2 mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </button>

                    <div class="text-center small text-muted">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--fs-teal);">Daftar Sekarang</a>
                    </div>
                </form>

                <div class="mt-4 pt-3 border-top small text-muted" style="border-color: var(--fs-border) !important;">
                    <div class="fw-semibold text-dark mb-1">Akun Demo (Seeder):</div>
                    <div>Customer: <code>budi@example.com</code> / <code>Customer123!</code></div>
                    <div>Admin: <code>admin@frozensea.id</code> / <code>Admin123!</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
