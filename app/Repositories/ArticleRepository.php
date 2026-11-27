<?php

namespace App\Repositories;

use App\Contracts\Interfaces\ArticleRepositoryInterface;
use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ArticleRepository implements ArticleRepositoryInterface
{
    public function getAllArticles()
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->latest()
            ->get();
    }

    public function createArticle(array $articleDetails)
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

    public function getArticleById(int $articleId)
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->find($articleId);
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

}
