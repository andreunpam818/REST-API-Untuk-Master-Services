@extends('layouts.admin')

@section('content')
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            @can('manage-services')
                <button class="btn btn-primary" onclick="openCreateModal()">Tambah Service</button>
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h1>Service Data</h1>

            <div class="mb-3">
                <input type="text" id="searchService" class="form-control" placeholder="Cari nama atau deskripsi service...">
            </div>

            <div id="alertMessage"></div>

            <div class="table-responsive">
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
                    <tbody id="serviceTable"></tbody>
                </table>
            </div>

            <div id="pagination" class="d-flex justify-content-between align-items-center mt-3"></div>
        </div>
    </div>

    <div class="modal fade" id="serviceModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="serviceForm">
                        <input type="hidden" id="serviceId">

                        <div class="mb-3">
                            <label for="name" class="form-label">Service Name</label>
                            <input type="text" id="name" class="form-control">
                            <div class="text-danger small" id="nameError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" class="form-control" rows="3"></textarea>
                            <div class="text-danger small" id="descriptionError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" id="price" class="form-control" min="0" step="0.01">
                            <div class="text-danger small" id="priceError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="duration_days" class="form-label">Duration (days)</label>
                            <input type="number" id="duration_days" class="form-control" min="1">
                            <div class="text-danger small" id="duration_daysError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                            <div class="text-danger small" id="statusError"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveService()">Save</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/service.js') }}"></script>
@endsection