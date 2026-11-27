<?php

namespace App\Services;

use App\Contracts\Interfaces\CategoryRepositoryInterface;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function getAllCategories(int $perPage = 10)
    {
        return $this->categoryRepository->getAllCategories($perPage);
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
        $category = $this->categoryRepository->getCategoryById($categoryId);

        if (!$category) {
            return null;
        }

        return $this->categoryRepository->updateCategory($category, $newDetails);
    }

    public function deleteCategory(int $categoryId)
    {
        $category = $this->categoryRepository->getCategoryById($categoryId);

        if (!$category) {
            return false;
        }

        if ($category->articles()->exists()){
            throw ValidationException::withMessages([
                'category' => ['Kategori tidak dapat dihapus karena masih digunakan artikel.'],
            ]);
        }

        return $this->categoryRepository->deleteCategory($category);
    }

    public function searchCategories(string $search, int $perPage = 10)
    {
        return $this->categoryRepository->searchCategories($search, $perPage);
    }
}
