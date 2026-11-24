<?php

namespace App\Repositories;

use App\Contracts\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAllCategories()
    {
        return Category::all();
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
}
