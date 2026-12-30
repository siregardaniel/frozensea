@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan operasional dan transaksi toko FrozenSea')

@section('content')
{{-- Highlight Total Transaksi + KPIs --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-4">
        <div class="rounded-4 p-4 text-white h-100 shadow-sm d-flex flex-column justify-content-between"
             style="background: linear-gradient(135deg, var(--fs-navy-deep) 0%, var(--fs-teal) 100%);">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                    <div class="small text-white-50 fw-semibold mb-1">Total Transaksi Terverifikasi</div>
                    <div class="h2 fw-bold mb-0">Rp {{ number_format($totalTransactionAmount, 0, ',', '.') }}</div>
                </div>
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                      style="width: 44px; height: 44px; background: rgba(255,255,255,0.16);">
                    <i class="bi bi-cash-stack fs-5"></i>
                </span>
            </div>
            <div class="small text-white-50 mt-3 pt-2 border-top" style="border-color: rgba(255,255,255,0.14) !important;">
                Jumlah rupiah dari pesanan yang pembayarannya berstatus <strong>Terverifikasi</strong>.
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="fs-stat-card flex-column">
            <span class="fs-stat-icon" style="background: #E0F2FE; color: #0284C7;">
                <i class="bi bi-hourglass-split"></i>
            </span>
            <div class="mt-2">
                <div class="fs-stat-label">Perlu Verifikasi</div>
                <div class="fs-stat-value">{{ $pendingVerificationOrders }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="fs-stat-card flex-column">
            <span class="fs-stat-icon" style="background: #CFFAFE; color: #0E7490;">
                <i class="bi bi-box-seam"></i>
            </span>
            <div class="mt-2">
                <div class="fs-stat-label">Diproses</div>
                <div class="fs-stat-value">{{ $processingOrders }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="fs-stat-card flex-column">
            <span class="fs-stat-icon" style="background: #DCFCE7; color: #166534;">
                <i class="bi bi-check2-circle"></i>
            </span>
            <div class="mt-2">
                <div class="fs-stat-label">Selesai</div>
                <div class="fs-stat-value">{{ $completedOrders }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-12 col-xl-2">
        <div class="fs-stat-card flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-center w-100">
                <span class="small text-muted fw-semibold">Produk</span>
                <span class="fw-bold" style="color: var(--fs-navy);">{{ $totalProducts }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center w-100">
                <span class="small text-muted fw-semibold">Kategori</span>
                <span class="fw-bold" style="color: var(--fs-navy);">{{ $totalCategories }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center w-100">
                <span class="small text-muted fw-semibold">Customer</span>
                <span class="fw-bold" style="color: var(--fs-navy);">{{ $totalCustomers }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Pesanan Terbaru --}}
    <div class="col-12">
        <div class="fs-card overflow-hidden">
            <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: var(--fs-border) !important;">
                <h2 class="h6 fw-bold mb-0" style="color: var(--fs-navy);">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-ocean">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table fs-table">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Customer</th>
                            <th class="text-end">Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="text-nowrap">
                                    <div class="fw-bold small" style="color: var(--fs-navy);">{{ $order->order_number }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $order->order_date->format('d M Y, H:i') }}</div>
                                </td>
                                <td>{{ $order->user?->name ?? '-' }}</td>
                                <td class="text-end fw-semibold text-nowrap">{{ $order->formatted_total }}</td>
                                <td class="text-nowrap">
                                    @if ($order->payment)
                                        <span class="badge-soft {{ $order->payment->status_badge_class }}">
                                            {{ $order->payment->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <span class="badge-soft {{ $order->status_badge_class }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-ocean">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Stok Menipis --}}
    <div class="col-12">
        <div class="fs-card overflow-hidden">
            <div class="p-3 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: var(--fs-border) !important;">
                <h2 class="h6 fw-bold mb-0" style="color: var(--fs-navy);">Perhatian Stok (&le; 5)</h2>
                <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="small text-decoration-none fw-semibold" style="color: var(--fs-teal);">Kelola Stok</a>
            </div>
            <div class="p-3">
                @if ($lowStockProducts->isEmpty())
                    <div class="text-center text-muted small py-3">
                        <i class="bi bi-check-circle text-success fs-4 d-block mb-1"></i>
                        Seluruh stok produk dalam kondisi aman.
                    </div>
                @else
                    <div class="row g-3">
                        @foreach ($lowStockProducts as $lp)
                            <div class="col-md-6 col-xl-4">
                                <div class="d-flex align-items-center justify-content-between gap-2 p-2 px-3 rounded-3 h-100" style="background: var(--fs-ice);">
                                    <div class="d-flex align-items-center gap-2 flex-grow-1" style="min-width: 0;">
                                        <img src="{{ $lp->image_url }}" alt="{{ $lp->name }}"
                                             class="rounded-2 object-fit-cover flex-shrink-0" style="width: 48px; height: 38px;">
                                        <div style="min-width: 0;">
                                            <a href="{{ route('admin.products.edit', $lp) }}" class="small fw-semibold text-truncate d-block text-decoration-none" style="color: var(--fs-navy);">
                                                {{ $lp->name }}
                                            </a>
                                            <div class="text-muted" style="font-size: 0.72rem;">{{ $lp->category?->name }}</div>
                                        </div>
                                    </div>
                                    <span class="badge-soft {{ $lp->stock <= 0 ? 'badge-stock-out' : 'badge-stock-low' }} text-nowrap flex-shrink-0">
                                        {{ $lp->stock }} {{ $lp->unit }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
