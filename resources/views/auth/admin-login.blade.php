<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — FrozenSea</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/frozensea.css') }}">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3"
      style="background: linear-gradient(145deg, #072233 0%, #0B3147 55%, #0E7490 100%);">
    <div class="card border-0 rounded-4 shadow-lg overflow-hidden" style="max-width: 440px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="fs-brand-mark mx-auto mb-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-shield-lock fs-4"></i>
                </span>
                <h1 class="h4 fw-bold mb-1" style="color: var(--fs-navy);">Panel Admin FrozenSea</h1>
                <p class="small text-muted mb-0">Akun admin dibuat melalui seeder sistem.</p>
            </div>

            @include('layouts.partials.flash')

            <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Admin</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="admin@frozensea.id" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password admin" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                </div>

                <button type="submit" class="btn btn-navy w-100 py-2 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Dashboard
                </button>
            </form>

            <div class="text-center pt-2 border-top small" style="border-color: var(--fs-border) !important;">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Toko FrozenSea
                </a>
            </div>
        </div>
    </div>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
