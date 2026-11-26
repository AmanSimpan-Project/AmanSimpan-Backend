<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    protected ArticleService $articleService;

    public function __construct(ArticleService $articleService)
    {
        $this->articleService = $articleService;
    }

    public function index(): JsonResponse
    {
        $articles = $this->articleService->getAllArticles();

        return response()->json([
            'message' => 'Berhasil mengambil daftar artikel',
            'data' => ArticleResource::collection($articles),
        ], 200);
    }

    public function store(ArticleRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('articles', 'public');
        }

        $data['user_id'] = $request->user()->id;

        $article = $this->articleService->createArticle($data);
        $article->load(['user', 'category']);

        return response()->json([
            'message' => 'Artikel berhasil dibuat dan menunggu persetujuan',
            'data' => new ArticleResource($article),
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $article = $this->articleService->getArticleById((int) $id);

        if (!$article) {
            return response()->json([
                'message' => 'Artikel tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil detail artikel',
            'data' => new ArticleResource($article),
        ], 200);
    }
}
