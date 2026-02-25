<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Api\CategoryService as ApiCategoryService;
use Exception;

class CategoryController extends Controller
{
    private ApiCategoryService $apiCategoryService;
    public function __construct(ApiCategoryService $apiCategoryService)
    {
        $this->apiCategoryService = $apiCategoryService;
    }

    public function index()
    {
        $categories = $this->apiCategoryService->index();

        return ResponseFormatter::success($categories, "List Category");
    }

    public function show(string $slug)
    {
        try {
            $category = $this->apiCategoryService->show($slug);

            return ResponseFormatter::success($category, "List Data campaign berdasarkan kategori: $category->name");
        } catch (Exception $e) {
            return ResponseFormatter::error("Kategori Tidak Ditemukan");
        }
    }

    public function categoryHome()
    {
        try {
            $categories = $this->apiCategoryService->home();

            return ResponseFormatter::success($categories, "List Data Kategori For Home");
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }
}
