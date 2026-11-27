<?php

namespace App\Contracts\Interfaces;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    public function getAllCategories(int $perPage = 10): LengthAwarePaginator;

    public function createCategory(array $categoryDetails);

    public function getCategoryById(int $categoryId);

    public function updateCategory(Category $category, array $newDetails);

    public function deleteCategory(Category $category);

    public function searchCategories(string $search,int $perPage = 10): LengthAwarePaginator;
}
