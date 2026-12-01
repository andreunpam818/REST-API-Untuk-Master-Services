@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('orders.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <h1>Edit Order Data</h1>

    <form action="{{ route('orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')
        @include('order.form', ['order' => $order])
    </form>
@endsection
