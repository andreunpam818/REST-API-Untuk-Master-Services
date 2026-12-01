@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('services.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <h1>Edit Product Data</h1>

    <form action="{{ route('services.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        @include('products.form', ['product' => $product])
    </form>
@endsection
