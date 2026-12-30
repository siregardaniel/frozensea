@extends('layouts.app')

@section('title', '403 — Akses Ditolak')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6 text-center">
        <div class="fs-card p-5">
            <span class="fs-brand-mark mx-auto mb-3" style="width: 56px; height: 56px; background: #FEE2E2; color: #991B1B; box-shadow: none;">
                <i class="bi bi-shield-x fs-3"></i>
            </span>
            <h1 class="display-6 fw-bold mb-2" style="color: var(--fs-navy);">403</h1>
            <h2 class="h5 fw-bold mb-2" style="color: var(--fs-navy);">Akses Tidak Diizinkan</h2>
            <p class="text-muted small mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
            <a href="{{ route('home') }}" class="btn btn-ocean px-4">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
