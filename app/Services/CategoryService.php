<?php

namespace App\Services;

use App\Contracts\Interfaces\CategoryRepositoryInterface;

class CategoryService
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function getAllCategories()
    {
        return $this->categoryRepository->getAllCategories();
    }

    public function createCategory(array $categoryDetails)
    {
        return $this->categoryRepository->createCategory($categoryDetails);
    }

    public function getCategoryById(int $categoryId)
    {
        return $this->categoryRepository->getCategoryById($categoryId);
    }

    public function updateCategory(int $categoryId, array $newDetails)
    {
        return $this->categoryRepository->updateCategory($categoryId, $newDetails);
    }

    public function deleteCategory(int $categoryId)
    {
        return $this->categoryRepository->deleteCategory($categoryId);
    }
}
