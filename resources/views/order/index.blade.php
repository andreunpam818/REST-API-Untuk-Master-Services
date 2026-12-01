@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            @can('manage-orders')
            <a href="{{ route('orders.create') }}" class="btn btn-primary">Tambah Order</a>
            @endcan
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-12">
            <form action="{{ route('orders.index') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2 mb-3">
                <div class="flex-grow-1">
                    <label for="search" class="form-label mb-1">Customer</label>
                    <input type="text" id="search" name="search" class="form-control" placeholder="Cari customer name" value="{{ request('search') }}">
                </div>
                <div>
                    <label for="status" class="form-label mb-1">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($status_data as $statusValue => $statusLabel)
                            <option value="{{ $statusValue }}" {{ request('status') === $statusValue ? 'selected' : '' }}>{{ $statusLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary me-1">Cari</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Total Orders</div>
                    <h4 class="mb-0">{{ number_format($totalOrders) }}</h4>
                    
                        <small class="text-muted">
                            Jumlah order sesuai filter aktif.
                        </small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Total Amount</div>
                    <h4 class="mb-0">Rp {{ number_format($totalAmount, 0, ',', '.') }}</h4>

                     <small class="text-muted">
                            Jumlah total transaksi order sesuai filter aktif.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <h1>Order Data</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Order Number</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Customer Email</th>
                <th>order Date</th>
                <th>Total Price</th>
                <th>Order Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->service?->name ?? '-' }}</td>
                    <td>{{ $order->customer->email }}</td>
                    <td>{{ $order->order_date->format('Y-m-d') }}</td>
                    <td>{{ number_format($order->total_price, 2) }}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        @can('approve-order', $order)
                            <form action="{{ route('orders.approve', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin ingin menerima data ini?')">
                                @csrf
                                <button type="submit" class="btn btn-success">Approve</button>
                            </form>

                        @endcan

                        @can('view-orders')
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-primary">View Detail</a>
                        @endcan

                        @can('manage-orders')
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">Edit Data</a>
                        @endcan

                        @can('delete-orders')
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data order.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
@endsection
