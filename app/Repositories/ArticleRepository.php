<?php

namespace App\Repositories;

use App\Contracts\Interfaces\ArticleRepositoryInterface;
use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ArticleRepository implements ArticleRepositoryInterface
{
    public function getAllArticles(
        ?string $search = null,
        ?int $categoryId = null
    ): LengthAwarePaginator {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();
    }

    public function createArticle(array $articleDetails): Article
    {
        $userId = $articleDetails['user_id'] ?? null;
        unset($articleDetails['user_id']);

        $article = new Article($articleDetails);

        if ($userId !== null) {
            $article->user()->associate($userId);
        }

        $article->save();

        return $article;
    }

    public function getArticleById(int $articleId): ?Article
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->find($articleId);
    }

    public function getArticlesByUserId(int $userId): LengthAwarePaginator
    {
        return Article::with(['user', 'category', 'statusHistories'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate(5);
    }

    public function getUserArticleById(int $articleId, int $userId): ?Article
    {
        return Article::with(['user', 'category', 'statusHistories'])
            ->where('user_id', $userId)
            ->find($articleId);
    }

    public function getArticleForOwnershipCheck(int $articleId): ?Article
    {
        return Article::find($articleId);
    }

    public function updateRejectedArticle(
        int $articleId,
        int $userId,
        array $articleDetails
    ): ?Article {
        return DB::transaction(function () use ($articleId, $userId, $articleDetails) {
            $article = Article::where('user_id', $userId)
                ->where('status', ArticleStatus::REJECTED->value)
                ->lockForUpdate()
                ->find($articleId);

            if (!$article) {
                return null;
            }
            $article->fill($articleDetails);
            $article->status = ArticleStatus::PENDING;
            $article->published_at = null;
            $article->save();

            $article->statusHistories()->create([
                'status' => ArticleStatus::PENDING->value,
                'rejection_reason' => null,
            ]);

            return $article->load(['user', 'category', 'statusHistories']);
        });
    }

    public function deleteUserArticle(int $articleId, int $userId): bool
    {
        return DB::transaction(function () use ($articleId, $userId) {
            $article = Article::where('user_id', $userId)
                ->lockForUpdate()
                ->find($articleId);

            if (!$article) {
                return false;
            }

            return (bool) $article->delete();
        });
    }

    public function getPendingArticles(int $perPage = 10): LengthAwarePaginator
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PENDING->value)
            ->latest()
            ->paginate($perPage);
    }

    public function getPendingArticleById(int $articleId): ?Article
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PENDING->value)
            ->find($articleId);
    }

    public function moderateArticle(
        int $articleId,
        int $adminId,
        ArticleStatus $status,
        ?string $rejectionReason = null
    ): ?Article {
        if (!in_array($status, [
            ArticleStatus::PUBLISHED,
            ArticleStatus::REJECTED,
        ], true)) {
            throw new \InvalidArgumentException('Status moderasi tidak valid.');
        }

        return DB::transaction(function () use (
            $articleId,
            $adminId,
            $status,
            $rejectionReason
        ) {
            $article = Article::where('status', ArticleStatus::PENDING->value)
                ->lockForUpdate()
                ->find($articleId);

            if (!$article) {
                return null;
            }

            $article->status = $status;

            if ($status === ArticleStatus::PUBLISHED) {
                $article->published_at = now();
            } else {
                $article->published_at = null;
            }

            $article->save();

            $article->statusHistories()->create([
                'admin_id' => $adminId,
                'status' => $status->value,
                'rejection_reason' => $rejectionReason,
            ]);

            return $article->load(['user', 'category']);
        });
    }

    public function getLatestPublishedArticles(int $limit = 3)
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    public function getOtherPublishedArticles(
        int $excludeId,
        int $limit = 3
    ) {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->where('id', '!=', $excludeId)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
