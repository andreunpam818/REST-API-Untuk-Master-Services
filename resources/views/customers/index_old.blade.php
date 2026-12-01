@extends('layouts.admin')
@section('content')

<div class="class row mt-5">
    <div class="col-lg-12 d-flex justify-content-end">
        @can('manage-customers')
        <a href="{{ route('customers.create') }}" class="btn btn-primary">Tambah Customer</a>
        @endcan
    </div>
</div>

<div class="row mt-3">
    <div class="col-lg-12">
        <form action="{{ route('customers') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2 mb-3">
            <div class="flex-grow-1">
                <label for="search" class="form-label mb-1">Cari</label>
                <input type="text" id="search" name="search" class="form-control" placeholder="Nama atau email" value="{{ request('search') }}">
            </div>
            <div>
                <label for="city" class="form-label mb-1">Kota</label>
                <select id="city" name="city" class="form-select">
                    <option value="">Semua Kota</option>
                    @foreach ($cities as $cityOption)
                        <option value="{{ $cityOption }}" {{ request('city') === $cityOption ? 'selected' : '' }}>{{ $cityOption }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary me-1">Cari</button>
                <a href="{{ route('customers') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row">
<div class="col-lg-12">
<h1>Customer Data</h1>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
<thead>
<tr>
    <th scope="col">#</th>
    <th scope="col">Name</th>
    <th scope="col">Email</th>
    <th scope="col">City</th>
    <th scope="col">Action</th>
</tr>
</thead>
<tbody>
@forelse($customers as $customer)
<tr>
    <td>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
    <td>{{ $customer["name"] }}</td>
    <td>{{ $customer["email"] }}</td>
    <td>{{ $customer["city"] }}</td>
<td>
    @can('view-customers')
    <a href="{{ route('customers.show', $customer['id']) }}" class="btn btn-primary">View Detail</a>
    @endcan
    @can('manage-customers')
    <a href="{{ route('customers.edit', $customer['id']) }}" class="btn btn-warning">Edit Data</a>
    @endcan
    @can('delete-customers')
        <form action="{{ route('customers.delete', $customer['id']) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
    
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" >Delete</button>
        </form>
    @endcan
</td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center">Tidak ada data customer.</td>
</tr>
@endforelse
</tbody>
</table>    
</div>
<div class="col-lg-12">
    {{ $customers->links() }}   
</div>

@endsection
           