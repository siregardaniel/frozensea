@extends('layouts.admin')

@section('title', 'Data Customer')
@section('page_title', 'Data Customer')
@section('page_subtitle', 'Daftar akun customer terdaftar beserta jumlah pesanan (password tidak pernah ditampilkan)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $search }}" class="form-control" style="max-width: 300px;" placeholder="Cari nama, email, atau HP...">
        <button type="submit" class="btn btn-navy btn-sm px-3">Cari</button>
        @if ($search)
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Reset</a>
        @endif
    </form>
    <span class="badge-soft badge-status-verify">{{ $customers->total() }} customer</span>
</div>

<div class="fs-card overflow-hidden">
    <div class="table-responsive">
        <table class="table fs-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Nomor HP</th>
                    <th>Alamat</th>
                    <th class="text-center">Jumlah Pesanan</th>
                    <th>Tanggal Registrasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td class="text-muted small">{{ $customers->firstItem() + $loop->index }}</td>
                        <td class="fw-bold" style="color: var(--fs-navy);">{{ $customer->name }}</td>
                        <td class="small">{{ $customer->email }}</td>
                        <td class="small text-nowrap">{{ $customer->phone }}</td>
                        <td class="small text-muted" style="max-width: 280px;">{{ $customer->address }}</td>
                        <td class="text-center">
                            <span class="badge-soft badge-status-processing">{{ $customer->orders_count }}</span>
                        </td>
                        <td class="small text-muted text-nowrap">{{ $customer->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data customer ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $customers->links() }}
</div>
@endsection
