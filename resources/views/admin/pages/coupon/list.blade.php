@extends('admin.layouts.master')
@section('title', 'Coupon List')
@section('top-text', 'Coupon List!')
@section('content')
    @include('message')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center gap-1">
                    <h4 class="card-title flex-grow-1">All Categories List</h4>
                    <a href="{{ route('coupon.create') }}" class="btn btn-sm btn-primary">
                        Add Coupon
                    </a>
                </div>
                <div class="m-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-hover table-centered " id="coupon_table">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>Code</th>
                                    <th>Discount</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($coupons))
                                    @foreach ($coupons as $key => $coupon)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $coupon->code ?? '' }}</td>
                                            <td>{{ $coupon->disocunt ?? '' }}</td>
                                            <td>{{ $coupon->start_date ?? '' }}</td>
                                            <td>{{ $coupon->end_date ?? '' }}</td>
                                            <td>
                                                @if ($copon->status == 1)
                                                    <span
                                                        class="badge border border-success text-success  px-2 py-1 fs-13">Active</span>
                                                @else
                                                    <span class="badge border border-danger text-danger  px-2 py-1 fs-13">In
                                                        Active</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('coupon.show', $coupon->id) }}"
                                                        class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                    <a href="{{ route('coupon.edit', $coupon->id) }}"
                                                        class="btn btn-soft-primary btn-sm"><iconify-icon
                                                            icon="solar:pen-2-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                    <a href="#!" class="btn btn-soft-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#couponDeleteModal-{{ $coupon->id }}"><iconify-icon
                                                            icon="solar:trash-bin-minimalistic-2-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="couponDeleteModal-{{ $coupon->id }}"
                                            data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                                            aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="staticBackdropLabel"><img
                                                                src="{{ asset('assets/images/logo-sm.png') }}"
                                                                class="logo-lg" height="23px" alt="logo dark">
                                                            Confirmation
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p> Are you sure you want to delete this coupon?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <a href="{{ route('coupon.destroy', $coupon->id) }}"
                                                            class="btn btn-danger">Delete
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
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
