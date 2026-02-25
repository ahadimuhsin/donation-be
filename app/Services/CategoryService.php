<?php
namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryService{

    public function index(array $requestFilters)
    {
        $categories = Category::latest()->filter($requestFilters)->paginate(10);

        return $categories;
    }
    public function storeCategory(array $request)
    {
        $image = $request['image'];
        $image->storeAs('categories', $image->hashName(), 'public');

        $category = Category::create([
            'image'  => $image->hashName(),
            'name'   => $request["name"],
            'slug'   => Str::slug($request["name"], '-')
        ]);

        return $category;
    }

    public function updateCategory(array $request, Category $category)
    {
        $file = $request["image"] ?? null;

        if($file)
        {
            Storage::disk('public')->delete('categories/'.basename($category->image));

            $file->storeAs('categories', $file->hashName(), 'public');
        }

        $category->update([
            "name" => $request["name"],
            "slug" => Str::slug($request["name"], '-'),
            "image" => $file ? $file->hashName() : $category->getRawOriginal('image')
        ]);

        return $category;
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        Storage::disk('public')->delete('categories/'.basename($category->image));
        $category->delete();

        return $category;
    }
}
