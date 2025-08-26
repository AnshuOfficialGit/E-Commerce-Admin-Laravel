@extends('admin.layouts.master')
@section('title', 'Edit Category')
@section('top-text', 'Edit Category!')
@section('content')
    <div class="row">
        @include('message')
        <form action="{{ route('category.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xl-6 col-lg-6 ">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">General Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="category_name" class="form-label">Category
                                            Title</label>
                                        <input type="text" id="category_name" name="category_name"
                                            class="form-control @error('category_name') is-invalid @enderror"
                                            placeholder="Enter Title"
                                            value="{{ $category->category_name ?? old('category_name') }}">
                                        @error('category_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-0">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror bg-light-subtle" id="description"
                                            name="description" rows="4" placeholder="Type description">{{ $category->description ?? old('description') }}</textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <input type="hidden" name="category_id" value="{{ $category->id }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 ">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Meta Options</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="meta_title" class="form-label">Meta
                                            Title</label>
                                        <input type="text" id="meta_title" name="meta_title"
                                            class="form-control @error('meta_title') is-invalid @enderror"
                                            placeholder="Enter Title"
                                            value="{{ $category->meta_title ?? old('meta_title') }}">
                                        @error('meta_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-1">
                                        <label for="meta_keywords" class="form-label">Meta Keywords
                                            Keyword</label>
                                        <input type="text" id="meta_keywords" name="meta_keywords"
                                            class="form-control @error('meta_keywords') is-invalid @enderror"
                                            placeholder="Enter word" value="{{ $category->meta_keywords ?? old('meta_keywords') }}">
                                        @error('meta_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-0">
                                        <label for="meta_description" class="form-label">Description</label>
                                        <textarea class="form-control @error('meta_tag') is-invalid @enderror bg-light-subtle" name="meta_description"
                                            id="meta_description" rows="4" placeholder="Type description">{{ $category->meta_description ?? old('meta_tag') }}</textarea>
                                        @error('meta_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 ">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Add Thumbnail Photo</h4>
                    </div>
                    <div class="card-body">
                        <div class="image-upload-container">
                            <label for="image-upload" class="upload-box">
                                <div class="upload-instructions">
                                    <i class="upload-icon">📤</i>
                                    <p>Drop your images here, or <span class="browse-text">click to browse</span></p>
                                    <p class="note">1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed</p>
                                </div>
                                <input type="file" id="image-upload" name="category_image"
                                    accept="image/png, image/jpeg, image/gif" hidden>
                            </label>
                            <div id="preview-container" class="preview-container"></div>
                            @if ($category && $category->category_image)
                                <img src="{{ asset('uploads/category') }}/{{ $category->category_image }}" height="100px"
                                    width="100px" alt="">
                            @endif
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
                        <a href="{{ route('category.list') }}" class="btn btn-primary w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('scripts')

@endsection
