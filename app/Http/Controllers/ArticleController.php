<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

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
        $coverImagePath = null;

        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('articles', 'public');

            if ($coverImagePath === false) {
                throw new RuntimeException('Gagal menyimpan cover image.');
            }

            $data['cover_image'] = $coverImagePath;
        }

        $data['user_id'] = $request->user()->id;

        try {
            $article = $this->articleService->createArticle($data);
        } catch (Throwable $exception) {
            if ($coverImagePath !== null && ! Storage::disk('public')->delete($coverImagePath)) {
                throw new RuntimeException(
                    'Artikel gagal disimpan dan cover image gagal dihapus.',
                    0,
                    $exception
                );
            }

            throw $exception;
        }

        $article->load(['user', 'category']);

        return response()->json([
            'message' => 'Artikel berhasil dibuat dan menunggu persetujuan',
            'data' => new ArticleResource($article),
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $article = $this->articleService->getArticleById((int) $id);

        if (! $article) {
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
