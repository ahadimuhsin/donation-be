<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\CategoryService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;

class CategoryController extends Controller
{

    private CategoryService $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    public function index(Request $request)
    {
        $requestFilters = $request->only(["q"]);
        $categories = $this->categoryService->index($requestFilters);

        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(StoreCategoryRequest $request, CategoryService $categoryService)
    {
       $data = $request->validated();

       try {
        $this->categoryService->storeCategory($data);

        return redirect()->route('admin.category.index')->with(['success' => 'Data Berhasil Disimpan!']);
       } catch (Exception $e) {
        //redirect dengan pesan error
        return redirect()->route('admin.category.index')->with(['error' => 'Data Gagal Disimpan!']);
       }
    }

    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();

        try {
            $this->categoryService->updateCategory($data, $category);
        } catch (Exception $e) {
            # code...
            return redirect()->route('admin.category.index')->with(['error' => 'Data Gagal Diupdate! '.$e->getMessage()]);
        }

        return redirect()->route('admin.category.index')->with(['success' => 'Data Berhasil Diupdate!']);
    }

    public function destroy($id)
    {
        try {
            $this->categoryService->delete($id);
        } catch (Exception $e) {
            # code...
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        return response()->json([
            'status' => 'success'
        ]);
    }
}
