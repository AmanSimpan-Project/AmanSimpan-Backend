<?php

namespace App\Contracts\Interfaces;

interface CategoryRepositoryInterface
{
    public function getAllCategories();

    public function createCategory(array $categoryDetails);

    public function getCategoryById(int $categoryId);

    public function updateCategory(int $categoryId, array $newDetails);

    public function deleteCategory(int $categoryId);
}
