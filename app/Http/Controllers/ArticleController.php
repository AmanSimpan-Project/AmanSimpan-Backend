<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Http\Requests\ArticleRequest;
use App\Http\Requests\ArticleUpdateRequest;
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

    public function mine(): JsonResponse
    {
        $articles = $this->articleService->getArticlesByUserId(
            request()->user()->id
        );

        return response()->json([
            'message' => 'Berhasil mengambil daftar artikel milik pengguna',
            'data' => ArticleResource::collection($articles)->resolve(),
        ], 200);
    }

    public function myShow(string $id): JsonResponse
    {
        $article = $this->articleService->getUserArticleById(
            (int) $id,
            request()->user()->id
        );

        if (!$article) {
            return response()->json([
                'message' => 'Artikel milik Anda tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil detail artikel',
            'data' => new ArticleResource($article),
        ], 200);
    }

    public function update(
        string $id,
        ArticleUpdateRequest $request
    ): JsonResponse {
        $userId = $request->user()->id;
        $article = $this->articleService->getUserArticleById((int) $id, $userId);

        if (!$article) {
            $existing = $this->articleService->getArticleForOwnershipCheck((int) $id);

            if ($existing) {
                return response()->json([
                    'message' => 'Anda tidak memiliki akses untuk mengubah artikel ini',
                ], 403);
            }

            return response()->json([
                'message' => 'Artikel tidak ditemukan',
            ], 404);
        }

        if ($article->status !== ArticleStatus::REJECTED) {
            return response()->json([
                'message' => 'Hanya artikel dengan status ditolak yang dapat diedit dan dikirim ulang',
            ], 422);
        }

        $data = $request->validated();
        $oldCoverImage = $article->cover_image;
        $newCoverImage = null;

        if ($request->hasFile('cover_image')) {
            $newCoverImage = $request->file('cover_image')->store('articles', 'public');

            if ($newCoverImage === false) {
                throw new RuntimeException('Gagal menyimpan cover image.');
            }

            $data['cover_image'] = $newCoverImage;
        } elseif (array_key_exists('cover_image', $data) && $data['cover_image'] === null) {
            $data['cover_image'] = null;
        } else {
            unset($data['cover_image']);
        }

        try {
            $updated = $this->articleService->updateRejectedArticle(
                (int) $id,
                $userId,
                $data
            );
        } catch (Throwable $exception) {
            if ($newCoverImage !== null) {
                Storage::disk('public')->delete($newCoverImage);
            }

            throw $exception;
        }

        if (!$updated) {
            if ($newCoverImage !== null) {
                Storage::disk('public')->delete($newCoverImage);
            }

            return response()->json([
                'message' => 'Artikel ditolak tidak ditemukan atau sudah dikirim ulang',
            ], 404);
        }

        if ($newCoverImage !== null
            && $oldCoverImage
            && $oldCoverImage !== $newCoverImage
        ) {
            Storage::disk('public')->delete($oldCoverImage);
        } elseif (array_key_exists('cover_image', $data)
            && $data['cover_image'] === null
            && $oldCoverImage
        ) {
            Storage::disk('public')->delete($oldCoverImage);
        }

        return response()->json([
            'message' => 'Artikel berhasil diedit dan dikirim ulang untuk ditinjau',
            'data' => new ArticleResource($updated),
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $userId = request()->user()->id;
        $article = $this->articleService->getUserArticleById((int) $id, $userId);

        if (!$article) {
            $existing = $this->articleService->getArticleForOwnershipCheck((int) $id);

            if ($existing) {
                return response()->json([
                    'message' => 'Anda tidak memiliki akses untuk menghapus artikel ini',
                ], 403);
            }

            return response()->json([
                'message' => 'Artikel tidak ditemukan',
            ], 404);
        }

        $coverImage = $article->cover_image;

        if (!$this->articleService->deleteUserArticle((int) $id, $userId)) {
            return response()->json([
                'message' => 'Artikel gagal dihapus',
            ], 500);
        }

        if ($coverImage) {
            Storage::disk('public')->delete($coverImage);
        }

        return response()->json([
            'message' => 'Artikel berhasil dihapus',
        ], 200);
    }
}
