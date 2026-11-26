<?php

namespace App\Repositories;

use App\Contracts\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAllCategories(int $perPage = 10): LengthAwarePaginator
    {
        return Category::paginate($perPage)->withQueryString();
    }

    public function createCategory(array $categoryDetails)
    {
        return Category::create($categoryDetails);
    }

    public function getCategoryById(int $categoryId)
    {
        return Category::find($categoryId);
    }

    public function updateCategory(Category $category, array $newDetails)
    {
        $category->update($newDetails);

        return $category;
    }

    public function deleteCategory(Category $category)
    {
        return $category->delete();
    }

    public function searchCategories(string $search, int $perPage = 10): LengthAwarePaginator
    {
        return Category::where('name', 'like', '%' . $search . '%')
            ->paginate($perPage)
            ->withQueryString();
    }
}
