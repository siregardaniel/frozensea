@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page_title', 'Kelola Pesanan')
@section('page_subtitle', 'Verifikasi pembayaran, proses status berurutan, dan kelola pembatalan pesanan')

@section('content')
<div class="fs-card p-3 mb-4">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small mb-1">Cari Pesanan</label>
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm"
                   placeholder="No. pesanan, nama penerima, atau customer...">
        </div>
        <div class="col-md-4">
            <label class="form-label small mb-1">Filter Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-navy btn-sm flex-grow-1">Terapkan</button>
            @if ($search || $status)
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Reset</a>
            @endif
        </div>
    </form>

    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top" style="border-color: var(--fs-border) !important;">
        <a href="{{ route('admin.orders.index', array_filter(['q' => $search])) }}"
           class="btn btn-sm rounded-pill px-3 {{ ! $status ? 'btn-navy' : 'btn-light border' }}">Semua</a>
        @foreach ($statuses as $st)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $st, 'q' => $search])) }}"
               class="btn btn-sm rounded-pill px-3 {{ $status === $st ? 'btn-navy' : 'btn-light border' }}">
                {{ $st }}
            </a>
        @endforeach
    </div>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table fs-table">
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Customer</th>
                    <th>Tanggal</th>
                    <th class="text-end">Total</th>
                    <th>Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold" style="color: var(--fs-navy);">{{ $order->order_number }}</div>
                            <div class="small text-muted">{{ $order->items->sum('quantity') }} item</div>
                        </td>
                        <td>
                            <div class="fw-semibold small">{{ $order->user?->name ?? '-' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $order->user?->email ?? '' }}</div>
                        </td>
                        <td class="small text-muted text-nowrap">{{ $order->order_date->format('d M Y, H:i') }}</td>
                        <td class="text-end fw-bold text-nowrap" style="color: var(--fs-navy);">{{ $order->formatted_total }}</td>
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
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm {{ $order->status === 'Menunggu Verifikasi' ? 'btn-ocean' : 'btn-outline-ocean' }}">
                                {{ $order->status === 'Menunggu Verifikasi' ? 'Verifikasi' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada pesanan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $orders->links() }}
</div>
@endsection
