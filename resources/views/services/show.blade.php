@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            <a href="{{ route('services.index') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <h1>Service Details Data</h1>

    <dl class="row">
        <dt class="col-sm-3">Service Name</dt>
        <dd class="col-sm-9">{{ $service->name }}</dd>
        <dt class="col-sm-3">Description</dt>
        <dd class="col-sm-9">{{ $service->description ?? '-' }}</dd>
        <dt class="col-sm-3">Price</dt>
        <dd class="col-sm-9">{{ number_format($service->price, 2) }}</dd>
        <dt class="col-sm-3">Duration</dt>
        <dd class="col-sm-9">{{ $service->duration_days }} hari</dd>
        <dt class="col-sm-3">Status</dt>
        <dd class="col-sm-9">{{ $service->status }}</dd>
    </dl>
@endsection
