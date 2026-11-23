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

    public function updateCategory(int $categoryId, array $newDetails)
    {
        $category = Category::find($categoryId);
        if ($category) {
            $category->update($newDetails);
            return $category;
        }
        return null;
    }

    public function deleteCategory(int $categoryId)
    {
        $category = Category::find($categoryId);
        if ($category) {
            $category->delete();
            return true;
        }
        return false;
    }
}
