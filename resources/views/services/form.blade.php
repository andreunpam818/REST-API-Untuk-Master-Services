@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@elseif ($errors->any())
    <div class="alert alert-danger">Data layanan gagal disimpan. Periksa kembali isian yang ditandai.</div>
@endif

<div class="mb-3">
    <label for="name" class="form-label">Service Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="price" class="form-label">Price</label>
    <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $service->price ?? '') }}" min="0.01" step="0.01" required>
    @error('price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="duration_days" class="form-label">Duration (days)</label>
    <input type="number" class="form-control @error('duration_days') is-invalid @enderror" id="duration_days" name="duration_days" value="{{ old('duration_days', $service->duration_days ?? '') }}" min="1" step="1" required>
    @error('duration_days')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
        @foreach ([\App\Models\Service::STATUS_ACTIVE, \App\Models\Service::STATUS_INACTIVE] as $statusOption)
            <option value="{{ $statusOption }}" @selected(old('status', $service->status ?? \App\Models\Service::STATUS_ACTIVE) === $statusOption)>{{ $statusOption }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">{{ isset($service) ? 'Update Service Data' : 'Save Service Data' }}</button>
