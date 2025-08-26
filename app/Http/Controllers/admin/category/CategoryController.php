<?php

namespace App\Http\Controllers\admin\category;

use App\Helpers\UtilsHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\category\StoreRequest;
use App\Http\Requests\category\UpdateRequest;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('id', 'desc')->get();
        return view('admin.pages.category.list', compact('categories'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.category.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $fileName = null;
            if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
                $path = 'uploads/category';
                $file = $request->file('category_image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path($path), $fileName);
            } else {
                return redirect()->back()->with('error', 'Feature image is invalid or missing.');
            }
            $category = Category::create([
                'category_name'             => $request->category_name,
                'category_image'            => $fileName,
                'description'               => $request->description,
                'meta_title'                => $request->meta_title,
                'meta_keywords'             => $request->meta_keywords,
                'meta_description'          => $request->meta_description,
                'created_by'                => auth()->user()->id,
            ]);
            $code = UtilsHelper::getUniqueCode($request->category_name, $category->id);
            Category::where('id', $category->id)->update([
                'unique_id' => $code
            ]);
            if ($category) {
                DB::commit();
                return redirect()->route('category.list')->with('success', 'Category created successfully');
            } else {
                return redirect()->back()->with('error', 'Unable to create category');
            }
        } catch (Exception $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::where('id', $id)->first();
        return view('admin.pages.category.details', compact('category'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::where('id', $id)->first();
        return view('admin.pages.category.edit', compact('category'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $fileName = null;
            if ($request->hasFile('category_image') && $request->file('category_image')->isValid()) {
                $path = 'uploads/category';
                $file = $request->file('category_image');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path($path), $fileName);
            } else {
                $result = Category::where('id', $request->category_id)->first();
                $fileName = $result->category_image;
            }
            $category = Category::where('id', $request->category_id)->update([
                'category_name'             => $request->category_name,
                'category_image'            => $fileName,
                'description'               => $request->description,
                'meta_title'                => $request->meta_title,
                'meta_keywords'             => $request->meta_keywords,
                'meta_description'          => $request->meta_description,
                'updated_by'                => auth()->user()->id,
            ]);
            if ($category) {
                DB::commit();
                return redirect()->route('category.list')->with('success', 'Category updated successfully');
            } else {
                return redirect()->back()->with('error', 'Unable to update category');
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
            $category  = Category::where('id', $id)->first();
            if ($category) {
                $category->update(['deleted_by' => auth()->user()->id]);
                $category->delete();
                return redirect()->route('category.list')->with('success', 'Category deleted successfully.');
            } else {
                return redirect()->route('category.list')->with('success', 'Source Not Found.');
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
}
