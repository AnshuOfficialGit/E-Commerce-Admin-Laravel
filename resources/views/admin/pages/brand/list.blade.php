@extends('admin.layouts.master')
@section('title', 'Brand List')
@section('top-text', 'Brand List!')
@section('content')
    {{-- @include('message') --}}
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center gap-1">
                    <h4 class="card-title flex-grow-1">All Brand List</h4>
                    <a href="{{ route('brand.create') }}" class="btn btn-sm btn-primary">
                        Add Brand
                    </a>
                </div>
                <div class="m-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-hover table-centered " id="category_table">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>SR No.</th>
                                    <th>ID</th>
                                    <th>Brand</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($brands))
                                    @foreach ($brands as $key => $brand)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $brand->unique_id ?? '' }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    @if ($brand && $brand->brand_image)
                                                        <div
                                                            class="rounded bg-light avatar-md d-flex align-items-center justify-content-center">
                                                            <img src="{{ asset('uploads/brand') }}/{{ $brand->brand_image }}"
                                                                alt="" class="avatar-md">
                                                        </div>
                                                    @else
                                                        <div
                                                            class="rounded bg-light avatar-md d-flex align-items-center justify-content-center">
                                                            <img src="{{ asset('assets/images/product/p-1.png') }}"
                                                                alt="" class="avatar-md">
                                                        </div>
                                                    @endif
                                                    <p class="text-dark fw-medium fs-15 mb-0">
                                                        {{ $brand->brand_name ?? '' }}</p>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('brand.show', $brand->id) }}"
                                                        class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                    <a href="{{ route('brand.edit', $brand->id) }}"
                                                        class="btn btn-soft-primary btn-sm"><iconify-icon
                                                            icon="solar:pen-2-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                    <a href="#!" class="btn btn-soft-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#brandDeleteModal-{{ $brand->id }}"><iconify-icon
                                                            icon="solar:trash-bin-minimalistic-2-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="brandDeleteModal-{{ $brand->id }}"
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
                                                        <p> Are you sure you want to delete this brand?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <a href="{{ route('brand.destroy', $brand->id) }}"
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
