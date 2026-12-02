<?php

namespace App\Http\Controllers;

use App\Http\Resources\ArticleResource;
use App\Http\Resources\CategoryResource;
use App\Services\ArticleService;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    protected ArticleService $articleService;
    protected CategoryService $categoryService;

    public function __construct(
        ArticleService $articleService,
        CategoryService $categoryService
    ) {
        $this->articleService = $articleService;
        $this->categoryService = $categoryService;
    }

    public function index(): JsonResponse
    {
        $categories = $this->categoryService
            ->getAllCategories(50);

        $latestArticles = $this->articleService
            ->getLatestPublishedArticles(3);

        return response()->json([
            'message' => 'Berhasil mengambil data beranda',
            'data' => [
                'categories' => CategoryResource::collection(
                    $categories->items()
                )->resolve(),

                'latest_articles' => ArticleResource::collection(
                    $latestArticles
                )->resolve(),
            ],
        ], 200);
    }
}
