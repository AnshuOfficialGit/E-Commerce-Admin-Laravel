@extends('admin.layouts.master')
@section('title', 'Invoice List')
@section('top-text', 'Invoice List!')
@section('content')
    @include('message')
    <div class="row">
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 d-flex align-items-center gap-2">Total
                                Invoice</h4>
                            <p class="text-muted fw-medium fs-22 mb-0">2310</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:bill-list-bold-duotone"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 d-flex align-items-center gap-2">Pending
                                Invoice</h4>
                            <p class="text-muted fw-medium fs-22 mb-0">1000</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:bill-cross-bold-duotone"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 d-flex align-items-center gap-2">Paid
                                Invoice</h4>
                            <p class="text-muted fw-medium fs-22 mb-0">1310</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:bill-check-bold-duotone"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-2 d-flex align-items-center gap-2">Inactive
                                Invoice</h4>
                            <p class="text-muted fw-medium fs-22 mb-0">1243</p>
                        </div>
                        <div>
                            <div class="avatar-md bg-primary bg-opacity-10 rounded">
                                <iconify-icon icon="solar:bill-bold-duotone"
                                    class="fs-32 text-primary avatar-title"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center gap-1">
                    <h4 class="card-title flex-grow-1">All Categories List</h4>
                    <a href="{{ route('invoice.create') }}" class="btn btn-sm btn-primary">
                        Add Invoice
                    </a>
                </div>
                <div class="m-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-hover table-centered" id="invoice_table">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th style="width: 20px;">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck1">
                                            <label class="form-check-label" for="customCheck1"></label>
                                        </div>
                                    </th>
                                    <th>Invoice ID</th>
                                    <th>Billing Name</th>
                                    <th>Order Date</th>
                                    <th>Total</th>
                                    <th>Payment Method</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="customCheck2">
                                            <label class="form-check-label" for="customCheck2">&nbsp;</label>
                                        </div>
                                    </td>
                                    <td><a href="javascript: void(0);" class="text-body">#INV2540</a> </td>
                                    <td><img src="assets/images/users/avatar-2.jpg" class="avatar-sm rounded-circle me-2"
                                            alt="...">
                                        Michael A. Miner</td>
                                    <td> 07 Jan, 2023</td>
                                    <td> $452 </td>
                                    <td> Mastercard </td>
                                    <td> <span class="badge bg-success-subtle text-success py-1 px-2">Completed</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('invoice.show', 1) }}"
                                                class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken"
                                                    class="align-middle fs-18"></iconify-icon></a>
                                            <a href="{{ route('invoice.edit', 1) }}" class="btn btn-soft-primary btn-sm"
                                                data-bs-toggle="modal" data-bs-target="#staticBackdrop"><iconify-icon
                                                    icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>
                                            <a href="#!" class="btn btn-soft-danger btn-sm"><iconify-icon
                                                    icon="solar:trash-bin-minimalistic-2-broken"
                                                    class="align-middle fs-18"></iconify-icon></a>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer border-top">
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@endsection
