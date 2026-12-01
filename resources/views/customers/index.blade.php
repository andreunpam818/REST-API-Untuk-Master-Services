@extends('layouts.admin')
@section('content')

<div class="class row mt-5">
    <div class="col-lg-12 d-flex justify-content-end">
        @can('manage-customers')
        <button class="btn btn-primary" onclick="openCreateModal()">Tambah Customer</button>
        @endcan
    </div>
</div>


<div class="row">
    <div class="col-lg-12">
    <h1>Customer Data</h1>

    <div class="mb-3">
        <input type="text" id="searchCustomer" class="form-control" placeholder="Cari nama customer...">
    </div>

    <div id="alertMessage"></div>
    <div class="table-responsive">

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
            <tbody id="customerTable"></tbody>
        </table>    
    </div>

    
    <div class="col-lg-12">
        <div id="pagination" class="d-flex justify-content-between align-items-center mt-3"></div>
</div>

<div class="modal fade" id="customerModal" tabindex="1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class ="modal-body">
                <form id="customerForm">
                    <input type="hidden" name="customerId" id="customerId">
                    <div class="mb-3">
                        <label for="name" class="form-label">Customer Name</label>
                        <input type="text" name="name" id="name" class="form-control">
                        <div class="text-danger small" id="nameError"></div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Customer email</label>
                        <input type="email" name="email" id="email" class="form-control">
                        <div class="text-danger small" id="emailError"></div>
                    </div>

                    <div class="mb-3">
                        <label for="city" class="form-label">Customer city</label>
                        <input type="text" name="city" id="city" class="form-control">
                        <div class="text-danger small" id="cityError"></div>
                    </div>

                    <div class="mb-3">
                        <label for="province" class="form-label">Provinsi</label>
                        <select name="province" id="province" class="form-select">
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="province_name" id="province_name">
                    </div>

                     <div class="mb-3">
                        <label for="regency" class="form-label">Kabupaten/kota</label>
                        <select name="regency" id="regency" class="form-select">
                            <option value="">Pilih kabupaten/kota</option>
                        </select>
                        <input type="hidden" name="regency_name" id="regency_name">
                    </div>

                    <div class="mb-3">
                        <label for="district" class="form-label">Kecamatan</label>
                        <select name="district" id="district" class="form-select">
                            <option value="">Pilih kecamatan</option>
                        </select>
                        <input type="hidden" name="district_name" id="district_name">
                    </div>


                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn-secondary" onclick="saveCustomer()">Save</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/customer.js') }}"></script>
@endsection
           