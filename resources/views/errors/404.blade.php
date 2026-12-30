@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6 text-center">
        <div class="fs-card p-5">
            <span class="fs-brand-mark mx-auto mb-3" style="width: 56px; height: 56px; background: var(--fs-ice-deep); color: var(--fs-teal); box-shadow: none;">
                <i class="bi bi-compass fs-3"></i>
            </span>
            <h1 class="display-6 fw-bold mb-2" style="color: var(--fs-navy);">404</h1>
            <h2 class="h5 fw-bold mb-2" style="color: var(--fs-navy);">Halaman Tidak Ditemukan</h2>
            <p class="text-muted small mb-4">Halaman atau data yang Anda cari tidak tersedia atau telah dipindahkan.</p>
            <a href="{{ route('home') }}" class="btn btn-ocean px-4">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
