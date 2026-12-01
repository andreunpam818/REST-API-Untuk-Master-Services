@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('orders.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <h1>Order Details Data</h1>

    <dl class="row">
        <dt class="col-sm-3">Order Number</dt>
        <dd class="col-sm-9">{{ $order->order_number }}</dd>
        <dt class="col-sm-3">Customer Name</dt>
        <dd class="col-sm-9">{{ $order->customer->name }}</dd>
        <dt class="col-sm-3">Service</dt>
        <dd class="col-sm-9">{{ $order->service?->name ?? '-' }}</dd>
        <dt class="col-sm-3">Total Price</dt>
        <dd class="col-sm-9">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
        <dt class="col-sm-3">Customer Email</dt>
        <dd class="col-sm-9">{{ $order->customer->email }}</dd>
        <dt class="col-sm-3">Order Date</dt>
        <dd class="col-sm-9">{{ $order->order_date->format('d-m-Y') }}</dd>
        <dt class="col-sm-3">Status</dt>
        <dd class="col-sm-9">
            <span class="badge {{ $order->status === 'approved' ? 'text-bg-success' : 'text-bg-secondary' }}">
                {{ ucfirst($order->status) }}
            </span>
        </dd>
        @if ($order->approved_at)
            <dt class="col-sm-3">Approved By</dt>
            <dd class="col-sm-9">{{ $order->approver?->name ?? '-' }}</dd>
            <dt class="col-sm-3">Approved At</dt>
            <dd class="col-sm-9">{{ $order->approved_at->format('d-m-Y H:i') }}</dd>
        @endif
    </dl>
@endsection
