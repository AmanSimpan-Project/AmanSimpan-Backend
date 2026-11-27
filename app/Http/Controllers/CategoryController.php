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

    public function index(CategoryRequest $request)
    {
        $perPage = $request->validated()['per_page'] ?? 10;
        $categories = $this->categoryService->getAllCategories($perPage);

        return response()->json([
            'message' => 'Berhasil mengambil data kategori',
            'data' => CategoryResource::collection($categories)->resolve(),
            'pagination' => [
                'current_page' => $categories->currentPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
                'last_page' => $categories->lastPage(),
            ],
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

    public function show(int $id)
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

    public function update(CategoryRequest $request, int $id)
    {
        $updatedCategory = $this->categoryService->updateCategory(
            $id,
            $request->validated()
        );

        if (!$updatedCategory) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Kategori berhasil diperbarui',
            'data' => new CategoryResource($updatedCategory)
        ], 200);
    }

    public function destroy(int $id)
    {
        $deleted = $this->categoryService->deleteCategory($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ], 200);
    }

    public function search(CategoryRequest $request)
    {
        $validated = $request->validated();
        $search = trim($validated['search'] ?? '');
        $perPage = $validated['per_page'] ?? 10;

        $categories = $search !== ''
            ? $this->categoryService->searchCategories($search, $perPage)
            : $this->categoryService->getAllCategories($perPage);

        return response()->json([
            'message' => 'Berhasil mengambil kategori',
            'data' => CategoryResource::collection($categories)->resolve(),
            'pagination' => [
                'current_page' => $categories->currentPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
                'last_page' => $categories->lastPage(),
            ],
        ], 200);
    }
}
