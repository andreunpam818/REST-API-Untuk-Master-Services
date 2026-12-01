@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('services.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <h1>Input Product Data</h1>

    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        @include('products.form')
    </form>
@endsection
