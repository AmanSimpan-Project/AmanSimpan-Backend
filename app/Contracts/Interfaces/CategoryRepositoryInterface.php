<?php

namespace App\Contracts\Interfaces;

use App\Models\Category;

interface CategoryRepositoryInterface
{
    public function getAllCategories();

    public function createCategory(array $categoryDetails);

    public function getCategoryById(int $categoryId);

    public function updateCategory(Category $category, array $newDetails);

    public function deleteCategory(Category $category);
}
