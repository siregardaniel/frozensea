@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--fs-navy);">Checkout Pesanan</h1>
        <p class="text-muted mb-0">Pastikan data penerima dan metode transfer sudah sesuai sebelum mengonfirmasi pesanan.</p>
    </div>
    <a href="{{ route('cart.index') }}" class="btn btn-outline-ocean btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Keranjang
    </a>
</div>

<form action="{{ route('checkout.store') }}" method="POST" novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="fs-card p-4 mb-4">
                <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">
                    <i class="bi bi-geo-alt me-2 text-info-emphasis"></i>Data Penerima
                </h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="recipient_name" class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                        <input type="text" id="recipient_name" name="recipient_name"
                               value="{{ old('recipient_name', $user->name) }}"
                               class="form-control @error('recipient_name') is-invalid @enderror" required>
                        @error('recipient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="recipient_phone" class="form-label">Nomor HP Penerima <span class="text-danger">*</span></label>
                        <input type="text" id="recipient_phone" name="recipient_phone"
                               value="{{ old('recipient_phone', $user->phone) }}"
                               class="form-control @error('recipient_phone') is-invalid @enderror" required>
                        @error('recipient_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="shipping_address" class="form-label">Alamat Pengiriman Lengkap <span class="text-danger">*</span></label>
                        <textarea id="shipping_address" name="shipping_address" rows="3"
                                  class="form-control @error('shipping_address') is-invalid @enderror" required>{{ old('shipping_address', $user->address) }}</textarea>
                        @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="fs-card p-4">
                <h2 class="h6 fw-bold mb-1" style="color: var(--fs-navy);">
                    <i class="bi bi-bank me-2 text-info-emphasis"></i>Metode Pembayaran (Simulasi Transfer)
                </h2>
                <p class="small text-muted mb-3">Pilih bank tujuan transfer. Instruksi nomor rekening akan tampil setelah pesanan dikonfirmasi.</p>

                <div class="row g-2">
                    @foreach ($bankAccounts as $method => $info)
                        <div class="col-sm-6">
                            <label class="d-flex align-items-start gap-2 p-3 border rounded-3 h-100" style="cursor: pointer; border-color: var(--fs-border-strong) !important;">
                                <input type="radio" name="payment_method" value="{{ $method }}"
                                       class="form-check-input mt-1"
                                       {{ old('payment_method', array_key_first($bankAccounts)) === $method ? 'checked' : '' }} required>
                                <div>
                                    <div class="fw-bold small" style="color: var(--fs-navy);">{{ $method }}</div>
                                    <div class="small text-muted">{{ $info['account_number'] }}</div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('payment_method')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-lg-5">
            <div class="fs-card p-4">
                <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Ringkasan Pesanan</h2>
                <div class="d-flex flex-column gap-3 mb-3">
                    @foreach ($cart->items as $item)
                        <div class="d-flex align-items-center justify-content-between gap-2 pb-2 border-bottom" style="border-color: var(--fs-border) !important;">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}"
                                     class="rounded-2 object-fit-cover flex-shrink-0" style="width: 48px; height: 40px;">
                                <div class="min-w-0">
                                    <div class="small fw-semibold text-truncate" style="color: var(--fs-navy);">{{ $item->product->name }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">{{ $item->quantity }} x {{ $item->product->formatted_price }}</div>
                                </div>
                            </div>
                            <div class="small fw-bold text-nowrap" style="color: var(--fs-navy);">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Subtotal Produk</span>
                    <span class="fw-semibold">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-muted">Ongkos Kirim</span>
                    <span class="badge-soft badge-stock-ok">Rp 0 (Dihapus)</span>
                </div>
                <hr style="border-color: var(--fs-border);">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold" style="color: var(--fs-navy);">Total Pembayaran</span>
                    <span class="h4 fw-bold mb-0" style="color: var(--fs-teal);">
                        Rp {{ number_format($cart->total, 0, ',', '.') }}
                    </span>
                </div>

                <div class="alert alert-light border small text-muted rounded-3 mb-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Saat Anda mengonfirmasi, stok produk akan langsung dikunci dan dikurangi. Anda dapat membatalkan pesanan sebelum mengunggah bukti pembayaran.
                </div>

                <button type="submit" class="btn btn-ocean w-100 py-2">
                    <i class="bi bi-check2-circle me-2"></i>Konfirmasi Pesanan
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
