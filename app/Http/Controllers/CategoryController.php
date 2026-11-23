<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    private $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $categories = $this->categoryService->getAllCategories();
        return response()->json([
            'message' => 'Berhasil mengambil data kategori',
            'data' => CategoryResource::collection($categories)
        ], 200);
    }

    public function store(CategoryRequest $request)
    {
        $category = $this->categoryService->createCategory(
            $request->validated()
        );

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data' => new CategoryResource($category)
        ], 201);
    }

    public function show(string $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        if (!$category) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil data kategori',
            'data' => new CategoryResource($category)
        ], 200);
    }

    public function update(CategoryRequest $request, string $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        if (!$category) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $updatedCategory = $this->categoryService->updateCategory($id, $request->validated());

        return response()->json([
            'message' => 'Kategori berhasil diperbarui',
            'data' => new CategoryResource($updatedCategory)
        ], 200);
    }

    public function destroy(string $id)
    {
        $category = $this->categoryService->getCategoryById($id);

        if (!$category) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $this->categoryService->deleteCategory($id);

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ], 200);
    }
}
