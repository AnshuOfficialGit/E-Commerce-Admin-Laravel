<?php

namespace App\Http\Controllers\admin\product;

use App\Helpers\UtilsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\product\StoreRequest;
use App\Http\Requests\product\UpdateRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('product_category', 'product_brand', 'product_reviews', 'product_images')->orderBy('id', 'desc')->get();
        return view('admin.pages.product.list', compact('products'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        $brands = Brand::orderBy('id', 'desc')->get();
        return view('admin.pages.product.create', compact('categories', 'brands'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $fileName = null;
            $product = Product::create([
                "product_name"              => $request->product_name,
                "category_id"               => $request->category_id,
                "brand_id"                  => $request->brand_id,
                "price"                     => $request->price,
                "discount"                  => $request->discount,
                "tax"                       => $request->tax,
                "weight_type"               => $request->weight_type,
                "weight"                    => $request->weight,
                "stock_quantity"            => $request->stock_quantity,
                'delivery_option'           => $request->delivery_option,
                'shipping_charges'          => $request->shipping_charges,
                'variants_type'             => $request->variants_type,
                "description"               => $request->description,
                "additional_details"        => $request->additional_details,
                "meta_title"                => $request->meta_title,
                "meta_keywords"             => $request->meta_keywords,
                "meta_description"          => $request->meta_description,
                'created_by'                => auth()->user()->id,
            ]);
            if ($request->hasFile('product_image')) {
                foreach ($request->file('product_image') as $file) {
                    $path = 'uploads/product';
                    if ($file->isValid()) {
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path($path), $fileName);
                        ProductImage::create([
                            'product_image' => $fileName,
                            'product_id' => $product->id,
                        ]);
                    }
                }
            } else {
                return redirect()->back()->with('error', 'No images were uploaded.');
            }
            $code = UtilsHelper::getUniqueCode($request->product_name, $product->id);
            $sku_code = UtilsHelper::generateSKU($request->product_name, $request->category_id, $request->brand_id, $product->id);
            $barcodeData = DNS1D::getBarcodePNG($sku_code, 'C39', 3, 33);
            $fileName = $sku_code . '.png';
            $filePath = public_path('uploads/barcodes/' . $fileName);
            if (!file_exists(public_path('uploads/barcodes'))) {
                mkdir(public_path('uploads/barcodes'), 0777, true);
            }
            file_put_contents($filePath, base64_decode($barcodeData));
            Product::where('id', $product->id)->update([
                'unique_id' => $code,
                'product_sku' => $sku_code,
                'barcode_image' => $fileName,
            ]);
            if ($product) {
                DB::commit();
                return redirect()->route('product.list')->with('success', 'Product created successfully');
            } else {
                return redirect()->back()->with('error', 'Unable to create product');
            }
        } catch (Exception $th) {
            DB::rollBack();
            // dd($th->getMessage());
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('product_category', 'product_brand', 'product_reviews', 'product_images')->where('id', $id)->first();
        return view('admin.pages.product.details', compact('product'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::where('id', $id)->first();
        $categories = Category::orderBy('id', 'desc')->get();
        $brands = Brand::orderBy('id', 'desc')->get();
        return view('admin.pages.product.edit', compact('product', 'categories', 'brands'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $fileName = null;
            $product = Product::where('id', $request->product_id)->update([
                "product_name"              => $request->product_name,
                "category_id"               => $request->category_id,
                "brand_id"                  => $request->brand_id,
                "price"                     => $request->price,
                "discount"                  => $request->discount,
                "tax"                       => $request->tax,
                "weight_type"               => $request->weight_type,
                "weight"                    => $request->weight,
                "stock_quantity"            => $request->stock_quantity,
                'delivery_option'           => $request->delivery_option,
                'shipping_charges'          => $request->shipping_charges,
                'variants_type'             => $request->variants_type,
                "description"               => $request->description,
                "additional_details"        => $request->additional_details,
                "meta_title"                => $request->meta_title,
                "meta_keywords"             => $request->meta_keywords,
                "meta_description"          => $request->meta_description,
                'created_by'                => auth()->user()->id,
            ]);
            
            if ($request->hasFile('product_image')) {
                foreach ($request->file('product_image') as $file) {
                    $path = 'uploads/product';
                    if ($file->isValid()) {
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path($path), $fileName);
                        ProductImage::create([
                            'product_image' => $fileName,
                            'product_id' => $request->product_id,
                        ]);
                    }
                }
            }
            $code = UtilsHelper::getUniqueCode($request->product_name, $request->product_id);
            $sku_code = UtilsHelper::generateSKU($request->product_name, $request->category_id, $request->brand_id, $request->product_id);
            $barcodeData = DNS1D::getBarcodePNG($sku_code, 'C39', 3, 33);
            $fileName = $sku_code . '.png';
            $filePath = public_path('uploads/barcodes/' . $fileName);
            if (!file_exists(public_path('uploads/barcodes'))) {
                mkdir(public_path('uploads/barcodes'), 0777, true);
            }
            file_put_contents($filePath, base64_decode($barcodeData));
            Product::where('id', $request->product_id)->update([
                'unique_id' => $code,
                'product_sku' => $sku_code,
                'barcode_image' => $fileName,
            ]);
            if ($product) {
                DB::commit();
                return redirect()->route('product.list')->with('success', 'Product updated successfully');
            } else {
                return redirect()->back()->with('error', 'Unable to updated product');
            }
        } catch (Exception $th) {
            DB::rollBack();
            dd($th->getMessage());
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $product  = Product::where('id', $id)->first();
            if ($product) {
                $product->update(['deleted_by' => auth()->user()->id]);
                $product->delete();
                return redirect()->route('product.list')->with('success', 'Product deleted successfully.');
            } else {
                return redirect()->route('product.list')->with('success', 'Source Not Found.');
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
}
