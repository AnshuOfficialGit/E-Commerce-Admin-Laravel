<?php

namespace App\Http\Controllers\admin\brand;

use App\Helpers\UtilsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\brand\StoreRequest;
use App\Http\Requests\brand\UpdateRequest;
use App\Models\Brand;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::orderBy('id', 'desc')->get();
        return view('admin.pages.brand.list', compact('brands'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.brand.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $fileName = null;
            if ($request->hasFile('brand_image') && $request->file('brand_image')->isValid()) {
                $path = 'uploads/brand';
                $file = $request->file('brand_image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path($path), $fileName);
            } else {
                return redirect()->back()->with('error', 'Brand image is invalid or missing.');
            }
            $brand = Brand::create([
                'brand_name'                => $request->brand_name,
                'brand_image'               => $fileName,
                'description'               => $request->description,
                'meta_title'                => $request->meta_title,
                'meta_keywords'             => $request->meta_keywords,
                'meta_description'          => $request->meta_description,
                'created_by'                => auth()->user()->id,
            ]);
            $code = UtilsHelper::getUniqueCode($request->brand_name, $brand->id);
            Brand::where('id', $brand->id)->update([
                'unique_id' => $code
            ]);
            if ($brand) {
                DB::commit();
                return redirect()->route('brand.list')->with('success', 'Brand created successfully');
            } else {
                return redirect()->back()->with('error', 'Unable to create brand');
            }
        } catch (Exception $th) {
            DB::rollBack();
            dd($th->getMessage());
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $brand = Brand::where('id', $id)->first();
        return view('admin.pages.brand.details', compact('brand'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $brand = Brand::where('id', $id)->first();
        return view('admin.pages.brand.edit', compact('brand'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $fileName = null;
            if ($request->hasFile('brand_image') && $request->file('brand_image')->isValid()) {
                $path = 'uploads/brand';
                $file = $request->file('brand_image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path($path), $fileName);
            } else {
                $result = Brand::where('id', $request->brand_id)->first();
                $fileName = $result->brand_image;
            }
            $brand = Brand::where('id', $request->brand_id)->update([
                'brand_name'                => $request->brand_name,
                'brand_image'               => $fileName,
                'description'               => $request->description,
                'meta_title'                => $request->meta_title,
                'meta_keywords'             => $request->meta_keywords,
                'meta_description'          => $request->meta_description,
                'updated_by'                => auth()->user()->id,
            ]);
            if ($brand) {
                DB::commit();
                return redirect()->route('brand.list')->with('success', 'Brand updated successfully');
            } else {
                return redirect()->back()->with('error', 'Unable to update brand');
            }
        } catch (Exception $th) {
            DB::rollBack();


            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $brand  = Brand::where('id', $id)->first();
            if ($brand) {
                $brand->update(['deleted_by' => auth()->user()->id]);
                $brand->delete();
                return redirect()->route('brand.list')->with('success', 'Brand deleted successfully.');
            } else {
                return redirect()->route('brand.list')->with('success', 'Source Not Found.');
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
}
