@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('orders.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <h1>Input Order Data</h1>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        @include('order.form')
    </form>
@endsection
