<div class="mb-3">
    <label for="name" class="form-label">Customer Name</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name',$customer?->name ?? '') }}" placeholder="Customer Name">
    @error('name')
        <div class="text-danger">{{ $message }}</div>
    @enderror

</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="text" class="form-control" id="email" name="email" value="{{ old('email',$customer?->email ?? '') }}" placeholder="email">
    @error('email')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="city" class="form-label">City</label>
    <textarea class="form-control" id="city" name="city" placeholder="city">{{ old('city',$customer?->city ?? '') }}</textarea>
    @error('city')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Save' }}</button>
</div>
