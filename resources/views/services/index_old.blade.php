@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('services.create') }}" class="btn btn-primary">Tambah Service</a>
        </div>
    </div>

    <h1>Service Data</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Service Name</th>
                <th scope="col">Description</th>
                <th scope="col">Price</th>
                <th scope="col">Duration (days)</th>
                <th scope="col">Status</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>{{ $services->firstItem() + $loop->index }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($service->description, 60) }}</td>
                    <td>{{ number_format($service->price, 2) }}</td>
                    <td>{{ $service->duration_days }}</td>
                    <td>{{ $service->status }}</td>
                    <td>
                        <a href="{{ route('services.show', $service) }}" class="btn btn-primary">View Detail</a>
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">Edit Data</a>
                        <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data service.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $services->links() }}
@endsection
