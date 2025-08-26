@extends('admin.layouts.master')
@section('title', 'Product Details')
@section('top-text', 'Product Details')
@section('content')
    <div class="row">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            @if ($product && $product->product_images)
                                @foreach ($product->product_images as $key => $image)
                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                        <img src="{{ asset('uploads/product') }}/{{ $image->product_image }}" alt=""
                                            class="img-fluid bg-light rounded">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="carousel-indicators m-0 mt-2 d-lg-flex d-none position-static h-100">
                            @if ($product && $product->product_images)
                                @foreach ($product->product_images as $key => $image)
                                    <button type="button" data-bs-target="#carouselExampleFade"
                                        data-bs-slide-to="{{ $key }}" aria-current="true"
                                        aria-label="Slide {{ $key }}"
                                        class="w-auto h-auto rounded bg-light active">
                                        <img src="{{ asset('uploads/product') }}/{{ $image->product_image }}"
                                            class="d-block avatar-xl" alt="swiper-indicator-img">
                                    </button>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1">
                    <div class="d-flex justify-content-between">
                        <a href="javascript:void(0)"
                            class="fs-24 text-dark fw-medium">{{ $product->product_name ?? '' }}</a>
                        <h4 class="card-title text-danger"><a href="{{ route('product.list') }}">Go Back</a></h4>
                    </div>
                    </p>
                    <div class="d-flex gap-2 align-items-center">
                        <ul class="d-flex text-warning m-0 fs-20  list-unstyled">
                            <li>
                                <i class="bx bxs-star"></i>
                            </li>
                            <li>
                                <i class="bx bxs-star"></i>
                            </li>
                            <li>
                                <i class="bx bxs-star"></i>
                            </li>
                            <li>
                                <i class="bx bxs-star"></i>
                            </li>
                            <li>
                                <i class="bx bxs-star-half"></i>
                            </li>
                        </ul>
                        <p class="mb-0 fw-medium fs-18 text-dark">4.5 <span
                                class="text-muted fs-13">({{ count($product->product_reviews) }} Review)</span>
                        </p>
                        @php
                            $discounted_price = ($product->price * $product->discount) / 100;
                            $total_price = $product->price - $discounted_price;
                        @endphp
                    </div>
                    <h2 class="fw-medium my-3">{{ '₹ ' . $total_price ?? 0 }} <span
                            class="fs-16 text-decoration-line-through">{{ '₹ ' . $product->price ?? '' }}</span><small
                            class="text-danger ms-2">({{ $product->discount }} %Off)</small></h2>
                    <ul class="d-flex flex-column gap-2 list-unstyled fs-14 text-muted mb-0">
                        <li><span class="fw-medium text-dark">Unique Id</span><span
                                class="mx-2">:</span>{{ $product->unique_id ?? '' }}</li>
                        <li><span class="fw-medium text-dark">Product SKU</span><span
                                class="mx-2">:</span>{{ $product->product_sku ?? '' }}</li>
                        <li><span class="fw-medium text-dark">Stock Quantity</span><span
                                class="mx-2">:</span>{{ $product->stock_quantity ?? '' }}</li>
                        <li><span class="fw-medium text-dark">Weight </span><span
                                class="mx-2">:</span>{{ $product->weight ?? '' }} {{ $product->weight_type ?? '' }}</li>
                        <li><span class="fw-medium text-dark">Discount</span><span
                                class="mx-2">:</span>{{ $product->discount . ' %' ?? '' }}</li>
                        <li><span class="fw-medium text-dark">Tax</span><span class="mx-2">:</span>
                            {{ $product->tax . ' %' ?? '' }}</li>
                        <li><span class="fw-medium text-dark">Category</span><span
                                class="mx-2">:</span>{{ $product->product_category->category_name ?? '' }}
                        </li>
                        <li><span class="fw-medium text-dark">Brand</span><span
                                class="mx-2">:</span>{{ $product->product_brand->brand_name ?? '' }}</li>
                        <li><span class="fw-medium text-dark">Barcode</span><span class="mx-2">:</span><img
                                src="{{ asset('uploads/barcodes') }}/{{ $product->barcode_image }}" alt="" height="20px"></li>
                    </ul>
                    <h4 class="text-dark fw-medium mt-3">Description :</h4>
                    <p class="text-muted">{{ $product->description ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Additional Details</h4>
                </div>
                <div class="card-body">
                    <div class="">
                        <p>
                            {!! $product->additional_details ?? '' !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Top Review </h4>
                </div>
                <div class="card-body">
                    @if ($product && $product->product_reviews)
                        @foreach ($product->product_reviews as $rating)
                            <div class="d-flex align-items-center gap-2">
                                <img src="assets/images/users/avatar-6.jpg" alt="" class="avatar-md rounded-circle">
                                <div>
                                    <h5 class="mb-0">{{ $rating->user->name ?? '' }}</h5>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-3 mb-1">
                                <ul class="d-flex text-warning m-0 fs-20 list-unstyled">
                                    @for ($i = 0; $i < $rating->rating; $i++)
                                        <li>
                                            <i class="bx bxs-star"></i>
                                        </li>
                                    @endfor
                                </ul>
                                <p class="fw-medium mb-0 text-dark fs-15">{{ $rating->review_description ?? '' }}</p>
                            </div>
                            <p class="mb-0 text-dark fw-medium fs-15">Reviewed {{ $rating->created_at ?? '' }}
                            </p>
                        @endforeach
                    @else
                        <p class="text-danger">No rating for this product!</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@endsection
