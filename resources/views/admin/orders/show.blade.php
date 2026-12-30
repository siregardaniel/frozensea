@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number)
@section('page_title', $order->order_number)
@section('page_subtitle', 'Detail transaksi, verifikasi bukti pembayaran, dan proses pesanan')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-light border btn-sm rounded-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
    </a>
    <div class="d-flex align-items-center gap-2">
        <span class="badge-soft {{ $order->status_badge_class }} fs-6 px-3 py-2">{{ $order->status }}</span>
    </div>
</div>

@if ($order->status === 'Dibatalkan')
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-2"></i>Pesanan Telah Dibatalkan</div>
        <div class="small">
            Waktu pembatalan: {{ $order->cancelled_at?->format('d M Y, H:i') ?? '-' }}.
            @if ($order->cancel_reason)
                <br>Alasan: <strong>{{ $order->cancel_reason }}</strong>
            @endif
        </div>
    </div>
@endif

<div class="row g-4">
    {{-- Kolom Kiri: Item & Info Customer/Penerima --}}
    <div class="col-lg-7">
        <div class="fs-card overflow-hidden mb-4">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--fs-border) !important;">
                <h2 class="h6 fw-bold mb-0" style="color: var(--fs-navy);">Rincian Produk (Snapshot Checkout)</h2>
                <span class="small text-muted">{{ $order->order_date->format('d M Y, H:i') }}</span>
            </div>
            <div class="table-responsive">
                <table class="table fs-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="fw-semibold" style="color: var(--fs-navy);">
                                    {{ $item->product_name }}
                                    @if ($item->product && $item->product->trashed())
                                        <span class="badge bg-light text-muted border ms-1">Soft deleted</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">{{ $item->formatted_price }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end text-nowrap fw-bold">{{ $item->formatted_subtotal }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot style="background: #F8FBFD;">
                        <tr>
                            <td colspan="3" class="text-end small text-muted">Ongkos Kirim</td>
                            <td class="text-end small text-success fw-semibold">Rp 0</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold" style="color: var(--fs-navy);">Total Pesanan</td>
                            <td class="text-end fw-bold fs-5" style="color: var(--fs-teal);">{{ $order->formatted_total }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="fs-card p-4 mb-4">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Data Customer &amp; Penerima</h2>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="text-muted">Akun Customer</div>
                    <div class="fw-semibold" style="color: var(--fs-navy);">{{ $order->user?->name ?? '-' }}</div>
                    <div class="text-muted">{{ $order->user?->email ?? '' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Nama Penerima</div>
                    <div class="fw-semibold" style="color: var(--fs-navy);">{{ $order->recipient_name }}</div>
                    <div class="text-muted">{{ $order->recipient_phone }}</div>
                </div>
                <div class="col-12">
                    <div class="text-muted">Alamat Pengiriman</div>
                    <div class="fw-semibold" style="color: var(--fs-navy);">{{ $order->shipping_address }}</div>
                </div>
            </div>
        </div>

        {{-- Aksi Proses Status (Diproses -> Dikirim -> Selesai) --}}
        @if ($order->nextAllowedProcessStatus())
            @php $nextStatus = $order->nextAllowedProcessStatus(); @endphp
            <div class="fs-card p-4">
                <h2 class="h6 fw-bold mb-2" style="color: var(--fs-navy);">Proses Status Pesanan</h2>
                <p class="small text-muted mb-3">
                    Urutan status bersifat satu arah dan tidak dapat dilompati atau dimundurkan:
                    <code>Diproses &rarr; Dikirim &rarr; Selesai</code>.
                </p>
                <form action="{{ route('admin.orders.status', $order) }}" method="POST"
                      data-confirm="Ubah status pesanan menjadi '{{ $nextStatus }}'?">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                    <button type="submit" class="btn btn-ocean px-4">
                        <i class="bi {{ $nextStatus === 'Dikirim' ? 'bi-truck' : 'bi-check2-all' }} me-2"></i>
                        Tandai sebagai {{ $nextStatus }}
                    </button>
                </form>
            </div>
        @endif

        {{-- Pembatalan oleh Admin (hanya saat Menunggu Pembayaran, wajib alasan) --}}
        @if ($order->canBeCancelledByAdmin())
            <div class="fs-card p-4 border-danger-subtle mt-4">
                <h2 class="h6 fw-bold text-danger mb-2">Batalkan Pesanan (Admin)</h2>
                <p class="small text-muted mb-3">
                    Admin hanya dapat membatalkan pesanan saat berstatus <strong>Menunggu Pembayaran</strong>. Stok akan dikembalikan tepat satu kali.
                </p>
                <form action="{{ route('admin.orders.cancel', $order) }}" method="POST"
                      data-confirm="Yakin ingin membatalkan pesanan {{ $order->order_number }}? Stok akan dikembalikan.">
                    @csrf
                    <div class="mb-3">
                        <label for="cancel_reason" class="form-label small">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea id="cancel_reason" name="cancel_reason" rows="2"
                                  class="form-control @error('cancel_reason') is-invalid @enderror"
                                  placeholder="Jelaskan alasan pembatalan pesanan..." required>{{ old('cancel_reason') }}</textarea>
                        @error('cancel_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-3">
                        <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- Kolom Kanan: Verifikasi Pembayaran --}}
    <div class="col-lg-5">
        <div class="fs-card p-4">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Verifikasi Pembayaran</h2>

            @if ($order->payment)
                <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="text-muted">Status Pembayaran</span>
                    <span class="badge-soft {{ $order->payment->status_badge_class }}">{{ $order->payment->status }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Metode Pembayaran</span>
                    <span class="fw-semibold">{{ $order->payment->payment_method }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Nominal</span>
                    <span class="fw-bold" style="color: var(--fs-navy);">{{ $order->payment->formatted_amount }}</span>
                </div>
                @if ($order->payment->paid_at)
                    <div class="d-flex justify-content-between small mb-3">
                        <span class="text-muted">Tanggal Verifikasi</span>
                        <span class="fw-semibold">{{ $order->payment->paid_at->format('d M Y, H:i') }}</span>
                    </div>
                @endif

                @if ($order->payment->rejection_reason)
                    <div class="alert alert-warning border-0 rounded-3 small mt-2 mb-3">
                        <strong>Alasan penolakan sebelumnya:</strong><br>
                        {{ $order->payment->rejection_reason }}
                    </div>
                @endif

                <hr style="border-color: var(--fs-border);">

                <div class="small fw-semibold mb-2" style="color: var(--fs-navy);">Bukti Pembayaran (Disk Privat)</div>
                @if ($order->payment->proof)
                    <div class="fs-proof-frame mb-2">
                        <a href="{{ route('orders.payment-proof', $order) }}" target="_blank">
                            <img src="{{ route('orders.payment-proof', $order) }}" alt="Bukti transfer {{ $order->order_number }}">
                        </a>
                    </div>
                    <div class="text-center mb-3">
                        <a href="{{ route('orders.payment-proof', $order) }}" target="_blank" class="small text-decoration-none" style="color: var(--fs-teal);">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Buka ukuran penuh
                        </a>
                    </div>
                @else
                    <div class="p-4 text-center rounded-3 small text-muted mb-3" style="background: var(--fs-ice);">
                        <i class="bi bi-image fs-2 d-block mb-1 opacity-50"></i>
                        Customer belum mengunggah bukti pembayaran.
                    </div>
                @endif

                @if ($order->status === 'Menunggu Verifikasi' && $order->payment->status === 'Menunggu Verifikasi')
                    <form action="{{ route('admin.orders.approve-payment', $order) }}" method="POST" class="mb-3"
                          data-confirm="Terima pembayaran ini? Status pesanan akan berubah menjadi Diproses.">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 rounded-3 py-2 fw-semibold">
                            <i class="bi bi-check-circle me-2"></i>Terima Pembayaran (Verifikasi)
                        </button>
                    </form>

                    <div class="border-top pt-3" style="border-color: var(--fs-border) !important;">
                        <form action="{{ route('admin.orders.reject-payment', $order) }}" method="POST"
                              data-confirm="Tolak pembayaran ini? Customer akan diminta mengunggah ulang bukti.">
                            @csrf
                            <div class="mb-2">
                                <label for="rejection_reason" class="form-label small text-danger">Tolak Pembayaran — Alasan Wajib <span class="text-danger">*</span></label>
                                <textarea id="rejection_reason" name="rejection_reason" rows="2"
                                          class="form-control form-control-sm @error('rejection_reason') is-invalid @enderror"
                                          placeholder="Contoh: Nominal kurang atau gambar buram tidak terbaca" required>{{ old('rejection_reason') }}</textarea>
                                @error('rejection_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                                <i class="bi bi-x-octagon me-1"></i>Tolak Pembayaran
                            </button>
                        </form>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
