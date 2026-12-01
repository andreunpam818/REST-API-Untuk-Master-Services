@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('services.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <h1>Edit Service Data</h1>

    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')
        @include('services.form', ['service' => $service])
    </form>
@endsection
