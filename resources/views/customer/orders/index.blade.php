@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="color: var(--fs-navy);">Riwayat Pesanan</h1>
        <p class="text-muted mb-0">Pantau status pembayaran dan pengiriman seluruh pesanan Anda.</p>
    </div>
    <a href="{{ route('catalog.index') }}" class="btn btn-ocean btn-sm">
        <i class="bi bi-bag-plus me-1"></i>Belanja Lagi
    </a>
</div>

{{-- Filter Status --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('orders.index') }}" class="btn btn-sm rounded-pill px-3 {{ ! $status ? 'btn-navy' : 'btn-light border' }}">
        Semua
    </a>
    @foreach ($statuses as $st)
        <a href="{{ route('orders.index', ['status' => $st]) }}"
           class="btn btn-sm rounded-pill px-3 {{ $status === $st ? 'btn-navy' : 'btn-light border' }}">
            {{ $st }}
        </a>
    @endforeach
</div>

@if ($orders->isEmpty())
    <div class="fs-card p-5 text-center">
        <i class="bi bi-receipt display-4 text-muted d-block mb-3"></i>
        <h2 class="h5 fw-bold mb-2" style="color: var(--fs-navy);">Belum ada pesanan</h2>
        <p class="text-muted mb-4">Pesanan yang Anda buat akan muncul di sini beserta status terbarunya.</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-ocean">Mulai Belanja</a>
    </div>
@else
    <div class="fs-card overflow-hidden">
        <div class="table-responsive">
            <table class="table fs-table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>
                                <div class="fw-bold" style="color: var(--fs-navy);">{{ $order->order_number }}</div>
                                <div class="small text-muted">{{ $order->items->sum('quantity') }} item</div>
                            </td>
                            <td class="text-nowrap small text-muted">
                                {{ $order->order_date->format('d M Y, H:i') }}
                            </td>
                            <td class="fw-bold text-nowrap" style="color: var(--fs-navy);">
                                {{ $order->formatted_total }}
                            </td>
                            <td>
                                @if ($order->payment)
                                    <span class="badge-soft {{ $order->payment->status_badge_class }}">
                                        {{ $order->payment->status }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-soft {{ $order->status_badge_class }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($order->canUploadProof())
                                    <a href="{{ route('orders.payment', $order) }}" class="btn btn-sm btn-ocean me-1">
                                        {{ $order->payment->status === 'Ditolak' ? 'Unggah Ulang' : 'Bayar' }}
                                    </a>
                                @endif
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-ocean">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
@endif
@endsection
