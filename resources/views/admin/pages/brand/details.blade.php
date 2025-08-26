@extends('admin.layouts.master')
@section('title', 'Brand Details')
@section('top-text', 'Brand Details')
@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            @if ($brand && $brand->brand_image)
                                <div class="carousel-item active">
                                    <img src="{{ asset('uploads/brand') }}/{{ $brand->brand_image }}"
                                        alt="" class="img-fluid bg-light rounded">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between">
                        <h4 class="card-title">Brand Details</h4>
                        <h4 class="card-title text-danger"><a href="{{ route('brand.list') }}">Go Back</a></h4>
                    </div>

                </div>
                <div class="card-body">
                    <div class="">
                        <ul class="d-flex flex-column gap-3 list-unstyled fs-14 text-muted mb-0">
                            <li><span class="fw-medium text-dark">Brand Name</span><span
                                    class="mx-2">:</span>{{ $brand->brand_name ?? '' }}</li>
                            <li><span class="fw-medium text-dark">brand Description</span><span
                                    class="mx-2">:</span>{{ $brand->description ?? '' }}</li>
                            <li><span class="fw-medium text-dark">Mata Title</span><span
                                    class="mx-2">:</span>{{ $brand->meta_title ?? '' }}</li>
                            <li><span class="fw-medium text-dark">Meta Keywords </span><span
                                    class="mx-2">:</span>{{ $brand->meta_keywords ?? '' }}</li>
                            <li><span class="fw-medium text-dark">Meta Description</span><span
                                    class="mx-2">:</span>{{ $brand->meta_description ?? '' }}</li>
                            <li><span class="fw-medium text-dark">Created At</span><span class="mx-2">:</span>
                                {{ $brand->created_at ?? '' }}</li>

                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@endsection
