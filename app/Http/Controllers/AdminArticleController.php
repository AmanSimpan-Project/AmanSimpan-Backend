<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Http\Requests\ArticleModerationRequest;
use App\Http\Resources\ArticleResource;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminArticleController extends Controller
{
    protected ArticleService $articleService;

    public function __construct(ArticleService $articleService)
    {
        $this->articleService = $articleService;
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ])['per_page'] ?? 10;

        $articles = $this->articleService->getPendingArticles($perPage);

        return response()->json([
            'message' => 'Berhasil mengambil daftar artikel pending',
            'data' => ArticleResource::collection($articles)->resolve(),
            'pagination' => [
                'current_page' => $articles->currentPage(),
                'per_page' => $articles->perPage(),
                'total' => $articles->total(),
                'last_page' => $articles->lastPage(),
            ],
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $article = $this->articleService->getPendingArticleById($id);

        if (!$article) {
            return response()->json([
                'message' => 'Artikel pending tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil detail artikel',
            'data' => new ArticleResource($article),
        ], 200);
    }

    public function approve(int $id, Request $request): JsonResponse
    {
        $article = $this->articleService->moderateArticle(
            $id,
            $request->user()->id,
            ArticleStatus::PUBLISHED
        );

        if (!$article) {
            return response()->json([
                'message' => 'Artikel pending tidak ditemukan atau sudah dimoderasi',
            ], 404);
        }

        return response()->json([
            'message' => 'Artikel berhasil disetujui dan diterbitkan',
            'data' => new ArticleResource($article),
        ], 200);
    }

    public function reject(
        int $id,
        ArticleModerationRequest $request
    ): JsonResponse {
        $article = $this->articleService->moderateArticle(
            $id,
            $request->user()->id,
            ArticleStatus::REJECTED,
            $request->validated()['rejection_reason']
        );

        if (!$article) {
            return response()->json([
                'message' => 'Artikel pending tidak ditemukan atau sudah dimoderasi',
            ], 404);
        }

        return response()->json([
            'message' => 'Artikel berhasil ditolak',
            'data' => new ArticleResource($article),
        ], 200);
    }
}
