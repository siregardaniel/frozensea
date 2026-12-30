@extends('layouts.app')

@section('title', 'Pembayaran ' . $order->order_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('orders.show', $order) }}" class="small text-decoration-none text-muted d-inline-block mb-1">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Detail Pesanan
    </a>
    <h1 class="h3 fw-bold mb-1" style="color: var(--fs-navy);">Pembayaran Pesanan {{ $order->order_number }}</h1>
    <p class="text-muted mb-0">Lakukan simulasi transfer sesuai nominal lalu unggah bukti pembayaran (JPG/PNG maks. 2 MB).</p>
</div>

@if ($order->payment && $order->payment->status === 'Ditolak' && $order->payment->rejection_reason)
    <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Bukti Sebelumnya Ditolak</div>
        <div class="small">Alasan dari admin: <strong>{{ $order->payment->rejection_reason }}</strong>. Silakan unggah ulang bukti pembayaran yang benar.</div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <div class="fs-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">
                <i class="bi bi-bank me-2 text-info-emphasis"></i>Instruksi Transfer Bank (Simulasi)
            </h2>

            <div class="p-3 rounded-3 mb-3" style="background: var(--fs-ice);">
                <div class="small text-muted mb-1">Total yang Harus Ditransfer</div>
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="h4 fw-bold mb-0" style="color: var(--fs-teal);">{{ $order->formatted_total }}</span>
                    <button type="button" class="btn btn-sm btn-outline-ocean" data-copy-text="{{ $order->total_amount }}">
                        <i class="bi bi-copy me-1"></i>Salin
                    </button>
                </div>
                <div class="small text-muted mt-1">Hanya harga barang, tanpa ongkos kirim. Tidak ada batas waktu pembayaran.</div>
            </div>

            @if ($bankDetails)
                <div class="border rounded-3 p-3" style="border-color: var(--fs-border-strong) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Bank Tujuan</span>
                        <span class="fw-bold" style="color: var(--fs-navy);">{{ $bankDetails['bank'] }} (Kode: {{ $bankDetails['code'] }})</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted">Nomor Rekening</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold font-monospace fs-6" style="color: var(--fs-navy);">{{ $bankDetails['account_number'] }}</span>
                            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-copy-text="{{ preg_replace('/[^0-9]/', '', $bankDetails['account_number']) }}">
                                <i class="bi bi-copy"></i>
                            </button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Atas Nama</span>
                        <span class="fw-semibold small text-end">{{ $bankDetails['account_name'] }}</span>
                    </div>
                </div>
            @endif

            <div class="mt-3 d-flex justify-content-between align-items-center small">
                <span class="text-muted">Status Pesanan:</span>
                <span class="badge-soft {{ $order->status_badge_class }}">{{ $order->status }}</span>
            </div>
            <div class="mt-2 d-flex justify-content-between align-items-center small">
                <span class="text-muted">Status Pembayaran:</span>
                <span class="badge-soft {{ $order->payment->status_badge_class }}">{{ $order->payment->status }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="fs-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">
                <i class="bi bi-cloud-arrow-up me-2 text-info-emphasis"></i>
                {{ $order->payment && $order->payment->status === 'Ditolak' ? 'Unggah Ulang Bukti Pembayaran' : 'Unggah Bukti Pembayaran' }}
            </h2>

            @if ($order->canUploadProof())
                <form action="{{ route('orders.payment.upload', $order) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="proof" class="form-label">File Bukti Transfer (JPG/PNG, maks. 2 MB)</label>
                        <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                               data-preview-target="proofPreview"
                               class="form-control @error('proof') is-invalid @enderror" required>
                        <div id="proofPreviewError" class="text-danger small mt-1"></div>
                        @error('proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="fs-proof-frame mb-3">
                        <div id="proofPreviewPlaceholder" class="py-4 text-muted small">
                            <i class="bi bi-image fs-1 d-block mb-2 opacity-50"></i>
                            Pratinjau gambar bukti pembayaran akan tampil di sini.
                        </div>
                        <img id="proofPreview" src="#" alt="Pratinjau bukti pembayaran" class="d-none">
                    </div>

                    <div class="small text-muted mb-3">
                        <i class="bi bi-shield-lock me-1"></i>
                        Bukti pembayaran disimpan secara privat dan hanya dapat dilihat oleh Anda dan admin.
                    </div>

                    <button type="submit" class="btn btn-ocean w-100 py-2">
                        <i class="bi bi-send me-1"></i>Kirim Bukti Pembayaran
                    </button>
                </form>

                @if ($order->canBeCancelledByCustomer())
                    <hr class="my-4" style="border-color: var(--fs-border);">
                    <form action="{{ route('orders.cancel', $order) }}" method="POST"
                          data-confirm="Yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan.">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 rounded-3 btn-sm py-2">
                            <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan Sebelum Membayar
                        </button>
                    </form>
                @endif
            @else
                <div class="alert alert-info border-0 rounded-3 small">
                    Saat ini pesanan berstatus <strong>{{ $order->status }}</strong> sehingga tidak memerlukan unggahan bukti baru.
                </div>
                @if ($order->payment && $order->payment->proof)
                    <div class="fs-proof-frame">
                        <img src="{{ route('orders.payment-proof', $order) }}" alt="Bukti pembayaran">
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
