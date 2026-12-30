@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
    <div>
        <a href="{{ route('orders.index') }}" class="small text-decoration-none text-muted d-inline-block mb-1">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Pesanan
        </a>
        <h1 class="h3 fw-bold mb-0" style="color: var(--fs-navy);">{{ $order->order_number }}</h1>
        <div class="small text-muted">Dipesan pada {{ $order->order_date->format('d M Y, H:i') }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if ($order->canUploadProof())
            <a href="{{ route('orders.payment', $order) }}" class="btn btn-ocean">
                <i class="bi bi-upload me-1"></i>
                {{ $order->payment->status === 'Ditolak' ? 'Unggah Ulang Bukti' : 'Instruksi & Unggah Bukti' }}
            </a>
        @endif
        @if ($order->canBeCancelledByCustomer())
            <button type="button" class="btn btn-outline-danger rounded-3" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
            </button>
        @endif
    </div>
</div>

{{-- Status Timeline --}}
@if ($order->status !== 'Dibatalkan')
    @php
        $steps = [
            'Menunggu Pembayaran' => 'bi-wallet2',
            'Menunggu Verifikasi' => 'bi-hourglass-split',
            'Diproses' => 'bi-box-seam',
            'Dikirim' => 'bi-truck',
            'Selesai' => 'bi-check2-all',
        ];
        $stepKeys = array_keys($steps);
        $currentIdx = array_search($order->status, $stepKeys, true);
    @endphp
    <div class="fs-card p-3 p-md-4 mb-4">
        <div class="fs-timeline">
            @foreach ($steps as $label => $icon)
                @php
                    $idx = array_search($label, $stepKeys, true);
                    $state = $idx < $currentIdx ? 'done' : ($idx === $currentIdx ? 'active' : '');
                @endphp
                <div class="fs-timeline-step {{ $state }}">
                    <div class="fs-timeline-dot"><i class="bi {{ $icon }}"></i></div>
                    <div class="fs-timeline-label">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-2"></i>Pesanan Dibatalkan</div>
        <div class="small">
            Dibatalkan pada {{ $order->cancelled_at?->format('d M Y, H:i') ?? '-' }}.
            @if ($order->cancel_reason)
                <br>Alasan: <strong>{{ $order->cancel_reason }}</strong>
            @endif
        </div>
    </div>
@endif

{{-- Rejection Reason Banner --}}
@if ($order->payment && $order->payment->status === 'Ditolak' && $order->payment->rejection_reason)
    <div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Pembayaran Sebelumnya Ditolak</div>
            <div class="small">Alasan penolakan: <strong>{{ $order->payment->rejection_reason }}</strong></div>
        </div>
        @if ($order->canUploadProof())
            <a href="{{ route('orders.payment', $order) }}" class="btn btn-ocean btn-sm text-nowrap">
                <i class="bi bi-upload me-1"></i>Unggah Ulang Bukti
            </a>
        @endif
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Item Pesanan --}}
        <div class="fs-card overflow-hidden mb-4">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--fs-border) !important;">
                <h2 class="h6 fw-bold mb-0" style="color: var(--fs-navy);">Produk Dipesan</h2>
                <span class="badge-soft {{ $order->status_badge_class }}">{{ $order->status }}</span>
            </div>
            <div class="table-responsive">
                <table class="table fs-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="fw-semibold" style="color: var(--fs-navy);">
                                    {{ $item->product_name }}
                                    @if ($item->product && $item->product->trashed())
                                        <span class="badge bg-light text-muted border ms-1">Arsip</span>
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
                            <td colspan="3" class="text-end fw-bold" style="color: var(--fs-navy);">Total Pembayaran</td>
                            <td class="text-end fw-bold fs-5" style="color: var(--fs-teal);">{{ $order->formatted_total }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Data Penerima --}}
        <div class="fs-card p-4">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Data Penerima</h2>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="text-muted">Nama Penerima</div>
                    <div class="fw-semibold" style="color: var(--fs-navy);">{{ $order->recipient_name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Nomor HP</div>
                    <div class="fw-semibold" style="color: var(--fs-navy);">{{ $order->recipient_phone }}</div>
                </div>
                <div class="col-12">
                    <div class="text-muted">Alamat Pengiriman</div>
                    <div class="fw-semibold" style="color: var(--fs-navy);">{{ $order->shipping_address }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="fs-card p-4">
            <h2 class="h6 fw-bold mb-3" style="color: var(--fs-navy);">Informasi Pembayaran</h2>
            @if ($order->payment)
                <div class="d-flex justify-content-between align-items-center small mb-2">
                    <span class="text-muted">Status</span>
                    <span class="badge-soft {{ $order->payment->status_badge_class }}">{{ $order->payment->status }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Metode</span>
                    <span class="fw-semibold">{{ $order->payment->payment_method }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Nominal</span>
                    <span class="fw-bold" style="color: var(--fs-navy);">{{ $order->payment->formatted_amount }}</span>
                </div>
                @if ($order->payment->paid_at)
                    <div class="d-flex justify-content-between small mb-3">
                        <span class="text-muted">Diverifikasi</span>
                        <span class="fw-semibold">{{ $order->payment->paid_at->format('d M Y, H:i') }}</span>
                    </div>
                @endif

                @if ($order->payment->proof)
                    <hr style="border-color: var(--fs-border);">
                    <div class="small fw-semibold mb-2" style="color: var(--fs-navy);">Bukti Pembayaran Terunggah</div>
                    <div class="fs-proof-frame">
                        <a href="{{ route('orders.payment-proof', $order) }}" target="_blank">
                            <img src="{{ route('orders.payment-proof', $order) }}" alt="Bukti pembayaran {{ $order->order_number }}">
                        </a>
                    </div>
                    <div class="text-center mt-2">
                        <a href="{{ route('orders.payment-proof', $order) }}" target="_blank" class="small text-decoration-none" style="color: var(--fs-teal);">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Buka ukuran penuh
                        </a>
                    </div>
                @elseif ($order->canUploadProof())
                    <hr style="border-color: var(--fs-border);">
                    <a href="{{ route('orders.payment', $order) }}" class="btn btn-ocean w-100">
                        <i class="bi bi-upload me-1"></i>Unggah Bukti Pembayaran
                    </a>
                @endif
            @endif
        </div>
    </div>
</div>

{{-- Modal Batalkan Pesanan --}}
@if ($order->canBeCancelledByCustomer())
<div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom">
                <h2 class="modal-title h6 fw-bold" id="cancelOrderModalLabel" style="color: var(--fs-navy);">Batalkan Pesanan {{ $order->order_number }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">Stok produk pada pesanan ini akan dikembalikan otomatis setelah pesanan dibatalkan.</p>
                <label for="cancel_reason" class="form-label">Alasan Pembatalan (opsional)</label>
                <textarea id="cancel_reason" name="cancel_reason" rows="3" class="form-control" placeholder="Contoh: Salah memilih produk atau jumlah"></textarea>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Kembali</button>
                <button type="submit" class="btn btn-danger rounded-3">Ya, Batalkan Pesanan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
