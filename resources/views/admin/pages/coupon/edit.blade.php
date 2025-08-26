@extends('admin.layouts.master')
@section('title', 'Edit Category')
@section('top-text', 'Edit Category')
@section('content')
    @include('message')
    <div class="row">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Coupon Status</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="d-flex gap-2 align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input  @error('status') is-invalid @enderror" type="radio"
                                        name="status" id="status" value="{{ $coupon->status == 1 ? 'checked' : '' }}">
                                    <label class="form-check-label" for="status">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status"
                                    value="{{ $coupon->status == 0 ? 'checked' : '' }}">
                                <label class="form-check-label" for="status">
                                    In Active
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status"
                                    value="{{ $coupon->status == 2 ? 'checked' : '' }}">
                                <label class="form-check-label" for="status">
                                    Future Plan
                                </label>
                            </div>
                        </div>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Date Schedule</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="start-date" class="form-label text-dark">Start
                                    Date</label>
                                <input type="text" id="start-date"
                                    class="form-control @error('start_date') is-invalid @enderror flatpickr-input active"
                                    placeholder="dd-mm-yyyy" name="start_date" value="{{ $coupon->start_date ??old('start_date') }}" readonly="readonly">
                                @error('start_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-3">
                                <label for="end-date" class="form-label text-dark">End Date</label>
                                <input type="text" id="end-date" name="end_date"
                                    class="form-control @error('end_date') is-invalid @enderror flatpickr-input active"
                                    placeholder="dd-mm-yyyy" value="{{ $coupon->end_date ??old('end_date') }}" readonly="readonly">
                                @error('end_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Coupon Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="code" class="form-label">Coupons Code</label>
                                <input type="text" id="code" name="code"
                                    class="form-control @error('code') is-invalid @enderror"
                                    placeholder="Enter Coupon code" value="{{ $coupon->code ??old('code') }}">
                                @error('code')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="coupons_limits" class="form-label">Coupons
                                    Limits</label>
                                <input type="number" id="coupons_limits" name="coupons_limits"
                                    class="form-control @error('code') is-invalid @enderror" placeholder="limits nu" value="{{ $coupon->coupons_limits ??old('coupons_limits') }}">
                                @error('coupons_limits')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <h4 class="card-title mb-3 mt-2">Coupons Types</h4>
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="coupon_type" id="coupon_type" value="{{ $coupon->coupon_type == 1 ?'checked':"" }}">
                                <label class="form-check-label @error('coupon_type') is-invalid @enderror"
                                    for="coupon_type">
                                    Percentage
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="coupon_type" id="coupon_type" value="{{ $coupon->coupon_type == 1 ?'checked':"" }}">
                                <label class="form-check-label" for="coupon_type">
                                    Fixed Amount
                                </label>
                            </div>
                        </div>
                        @error('coupon_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="">
                                <label for="discount_value" class="form-label">Discount
                                    Value</label>
                                <input type="text" id="discount_value" name="discount_value"
                                    class="form-control @error('discount_value') is-invalid @enderror"
                                    placeholder="Enter discount value">
                                @error('discount_value')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-3 bg-light mb-3 rounded">
            <div class="row justify-content-end g-2">
                <div class="col-lg-2">
                    <button type="submit" class="btn btn-outline-secondary w-100">Save Change</button>
                </div>
                <div class="col-lg-2">
                    <a href="{{ route('coupon.list') }}" class="btn btn-primary w-100">Cancel</a>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@endsection
