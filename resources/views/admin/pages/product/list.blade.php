@extends('admin.layouts.master')
@section('title', 'Product List')
@section('top-text', 'Product List!')
@section('content')
    @include('message')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center gap-1">
                    <h4 class="card-title flex-grow-1">All Product List</h4>
                    <a href="{{ route('product.create') }}" class="btn btn-sm btn-primary">
                        Add Product
                    </a>
                </div>
                <div class="m-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-hover table-centered " id="product_table">
                            <thead class="bg-light-subtle">
                                <tr>
                                    <th>SR No.</th>
                                    <th>Product Name & SKU</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Category</th>
                                    <th>Rating</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($products))
                                    @foreach ($products as $key => $product)
                                        <tr>
                                            <td>
                                                {{ $key + 1 }}
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    @if ($product && $product->product_images)
                                                        <div
                                                            class="rounded bg-light avatar-md d-flex align-items-center justify-content-center">
                                                            <img src="{{ asset('uploads/product') }}/{{ $product->product_images[0]->product_image }}"
                                                                alt="" class="avatar-md">
                                                        </div>
                                                    @else
                                                        <div
                                                            class="rounded bg-light avatar-md d-flex align-items-center justify-content-center">
                                                            <img src="{{ asset('assets/images/product/p-1.png') }}"
                                                                alt="" class="avatar-md">
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <a href="{{ route('product.show', $product->id) }}"
                                                            class="text-dark fw-medium fs-15">{{ $product->product_name ?? '' }}</a>
                                                        <p class="text-muted mb-0 mt-1 fs-13">
                                                            <span>SKU : </span>{{ $product->unique_id ?? '' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $product->price ?? '0' }}</td>
                                            <td>
                                                <p class="mb-1 text-muted"><span
                                                        class="text-dark fw-medium">{{ $product->stock_quantity ?? '' }}
                                                        Item</span>
                                                </p>
                                            </td>
                                            <td> {{ $product->product_category->category_name ?? '' }}</td>
                                            <td> <span class="badge p-1 bg-light text-dark fs-12 me-1"><i
                                                        class="bx bxs-star align-text-top fs-14 text-warning me-1"></i>
                                                    {{ $product->avg_rating }}</span>
                                                {{ count($product->product_reviews) }}
                                                Review</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('product.show', $product->id) }}"
                                                        class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                    <a href="{{ route('product.edit', $product->id) }}"
                                                        class="btn btn-soft-primary btn-sm"><iconify-icon
                                                            icon="solar:pen-2-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                    <a href="#!" class="btn btn-soft-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#productDeleteModal-{{ $product->id }}"><iconify-icon
                                                            icon="solar:trash-bin-minimalistic-2-broken"
                                                            class="align-middle fs-18"></iconify-icon></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <div class="modal fade" id="productDeleteModal-{{ $product->id }}"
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
                                                        <p> Are you sure you want to delete this Product?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <a href="{{ route('product.destroy', $product->id) }}"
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
