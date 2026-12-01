<div class="mb-3">
    <label for="order_number" class="form-label">Order Number</label>
    <input type="text" class="form-control @error('order_number') is-invalid @enderror" id="order_number" name="order_number" value="{{ old('order_number', $order->order_number ?? '') }}" required>
    @error('order_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="order_date" class="form-label">Order Date</label>
    <input type="date" class="form-control @error('order_date') is-invalid @enderror" id="order_date" name="order_date" value="{{ old('order_date', isset($order) ? $order->order_date?->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
    @error('order_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="customer_id" class="form-label">Customer</label>
    <select class="form-select @error ('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
        <option value="">-- Pilih Customer --</option>
        @foreach ($customers as $customer)
            <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                {{ $customer->name }}
            </option>
        @endforeach
    </select>
    @error('customer_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="service_id" class="form-label">Service</label>
    <select class="form-select @error('service_id') is-invalid @enderror" id="service_id" name="service_id" required>
        <option value="">-- Pilih Service --</option>
        @foreach ($services as $service)
            @php
                $isCurrentService = isset($order) && $order->service_id === $service->id;
                $isSelectable = $service->status === \App\Models\Service::STATUS_ACTIVE || $isCurrentService;
            @endphp
            <option value="{{ $service->id }}" @disabled(! $isSelectable) {{ (string) old('service_id', $order->service_id ?? '') === (string) $service->id ? 'selected' : '' }}>
                {{ $service->name }} ({{ $service->status }})
            </option>
        @endforeach
    </select>
    @error('service_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="total_price" class="form-label">Total Price</label>
    <input type="number" class="form-control @error('total_price') is-invalid @enderror" id="total_price" name="total_price" value="{{ old('total_price', $order->total_price ?? '') }}" min="0" step="0.01" required>
    @error('total_price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
        @foreach (\App\Models\Order::STATUSES as $value => $label)
            <option value="{{ $value }}" {{ old('status', $order->status ?? 'pending') === $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">{{ isset($order) ? 'Update Order Data' : 'Save Order Data' }}</button>
<a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
