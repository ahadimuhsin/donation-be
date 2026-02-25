<?php

namespace App\Services\Api;

use App\Models\Category;
use Exception;

class CategoryService{
    public function index()
    {
        $categories = Category::latest()->paginate(12);

        return $categories;
    }

    public function show(string $slug)
    {
        try {
            $category = Category::with(["campaigns.user", "campaigns.sumDonation"])
            ->where("slug", $slug)
            ->first();

            return $category;

        } catch (Exception $e) {
            
            throw new Exception($e->getMessage());
        
        }
    }

    public function home()
    {
        $categories = Category::latest()->take(3)->get();

        return $categories;
    }
}