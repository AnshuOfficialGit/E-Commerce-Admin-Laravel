@extends('admin.layouts.master')
@section('title', 'Create Product')
@section('top-text', 'Create Product')
@section('content')
    <div class="row">
        @include('message')
        <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data" id="product_form">
            @csrf
            <div class="row">
                <div class="col-xl-12 col-lg-12 ">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">General Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="product_name" class="form-label">Product Name</label>
                                        <input type="text" id="product_name" name="product_name"
                                            class="form-control @error('product_name') is-invalid @enderror"
                                            placeholder="Enter product name" value="{{ old('product_name') }}">
                                        @error('product_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="category_id" class="form-label">Select Category</label>
                                        <select id="category_id" name="category_id"
                                            class="form-control @error('category_id') is-invalid @enderror"  data-choices
                                            data-choices-groups data-placeholder="Category">
                                            <option value="">Select Category</option>
                                            @if (!empty($categories))
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            @endif

                                        </select>
                                        @error('category_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="brand_id" class="form-label">Select Brand</label>
                                        <select id="brand_id" name="brand_id"
                                            class="form-control @error('brand_id') is-invalid @enderror" data-choices
                                            data-choices-groups data-placeholder="Brand">
                                            <option value="">Select Brand</option>
                                            @if (!empty($brands))
                                                @foreach ($brands as $brand)
                                                    <option value="{{ $brand->id }}">{{ $brand->brand_name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('brand_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price</label>
                                        <input type="text" id="price" name="price"
                                            class="form-control @error('price') is-invalid @enderror"
                                            placeholder="Enter product price" value="{{ old('price') }}">
                                        @error('price')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="discount" class="form-label">Discount</label>
                                        <input type="text" id="discount" name="discount"
                                            class="form-control @error('discount') is-invalid @enderror"
                                            placeholder="Enter product discount" value="{{ old('discount') }}">
                                        @error('discount')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="tax" class="form-label">Tax</label>
                                        <input type="text" id="tax" name="tax"
                                            class="form-control @error('tax') is-invalid @enderror"
                                            placeholder="Enter product tax" value="{{ old('tax') }}">
                                        @error('tax')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="weight_type" class="form-label">Select Unit Type</label>
                                        <select id="weight_type" name="weight_type"
                                            class="form-control @error('weight_type') is-invalid @enderror" data-choices
                                            data-choices-groups data-placeholder="Unit Type">
                                            <option value="">Unit Type</option>
                                            <option value="kg">KG</option>
                                            <option value="grams">GM</option>
                                            <option value="liters">Liters</option>
                                            <option value="packets">Packets</option>
                                        </select>
                                        @error('weight_type')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="weight" class="form-label">Unit</label>
                                        <input type="text" id="weight" name="weight"
                                            class="form-control @error('weight') is-invalid @enderror"
                                            placeholder="Enter product unit" value="{{ old('weight') }}">
                                        @error('weight')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="variants_type" class="form-label">Select Product Variants</label>
                                        <select id="variants_type" name="variants_type"
                                            class="form-control @error('variants_type') is-invalid @enderror" data-choices
                                            data-choices-groups data-placeholder="Product Variants">
                                            <option value=""> Variants Type</option>
                                            <option value="small">Small</option>
                                            <option value="Medium">Medium</option>
                                            <option value="large">Large</option>
                                            <option value="packets">Packets</option>
                                        </select>
                                        @error('variants_type')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="stock_quantity" class="form-label">Stock Quantity</label>
                                        <input type="text" id="stock_quantity" name="stock_quantity"
                                            class="form-control @error('stock_quantity') is-invalid @enderror"
                                            placeholder="Enter product stock quantity"
                                            value="{{ old('stock_quantity') }}">
                                        @error('stock_quantity')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="delivery_option" class="form-label">Select Delivery Options</label>
                                        <select id="delivery_option" name="delivery_option"
                                            class="form-control @error('delivery_option') is-invalid @enderror"
                                            data-choices data-choices-groups data-placeholder="Delivery Options">
                                            <option value=""> Delivery Options</option>
                                            <option value="Same Day Delivery">Same Day Delivery</option>
                                            <option value="Express Delivery">Express Delivery</option>
                                        </select>
                                        @error('delivery_option')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-3">
                                        <label for="shipping_charges" class="form-label">Shipping Charges
                                            (Optional)</label>
                                        <input type="text" id="shipping_charges" name="shipping_charges"
                                            class="form-control @error('shipping_charges') is-invalid @enderror"
                                            placeholder="Enter product shipping charges"
                                            value="{{ old('shipping_charges') }}">
                                        @error('shipping_charges')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror bg-light-subtle" id="description"
                                            name="description" rows="4" placeholder="Type description">{{ old('description') }}</textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-0">
                                        <label for="additional_details" class="form-label">Additional Information (Expiry
                                            Date, Manufacturing Date, Origin, Allergy Information, Detailed Description,
                                            Nutritional Information etc.)</label>
                                        <textarea class="form-control @error('additional_details') is-invalid @enderror bg-light-subtle" id="summernote"
                                            name="additional_details" rows="6" placeholder="Type additional details">{{ old('additional_details') }}</textarea>
                                        @error('additional_details')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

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
                                            placeholder="Enter Title" value="{{ old('meta_title') }}">
                                        @error('meta_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-1">
                                        <label for="meta_keywords" class="form-label">Meta Keyword</label>
                                        <input type="text" id="meta_keywords" name="meta_keywords"
                                            class="form-control @error('meta_keywords') is-invalid @enderror"
                                            placeholder="Enter keyword" value="{{ old('meta_keywords') }}">
                                        @error('meta_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="mb-0">
                                        <label for="meta_description" class="form-label">Description</label>
                                        <textarea class="form-control @error('meta_description') is-invalid @enderror bg-light-subtle"
                                            name="meta_description" id="meta_description" rows="3" placeholder="Type description">{{ old('meta_description') }}</textarea>
                                        @error('meta_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 ">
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
                                        <p class="note">1600 x 1200 (4:3) recommended. PNG, JPG and GIF files are allowed
                                        </p>
                                    </div>
                                    <input type="file" id="image-upload" name="product_image[]"
                                        accept="image/png, image/jpeg, image/gif" multiple hidden>
                                </label>
                                <div id="preview-container" class="preview-container"></div>
                            </div>
                            @error('product_image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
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
                        <a href="{{ route('product.list') }}" class="btn btn-primary w-100">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('scripts')
@endsection
