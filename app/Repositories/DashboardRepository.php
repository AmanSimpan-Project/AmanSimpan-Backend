<?php

namespace App\Repositories;

use App\Contracts\Interfaces\DashboardRepositoryInterface;
use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Support\Facades\DB;

class DashboardRepository implements DashboardRepositoryInterface
{
    public function getArticleStatistics(): array
    {
        return [
            'total_articles' => Article::count(),
            'pending_articles' => Article::where(
                'status',
                ArticleStatus::PENDING
            )->count(),
            'published_articles' => Article::where(
                'status',
                ArticleStatus::PUBLISHED
            )->count(),
        ];
    }

    public function getMonthlyArticles(): array
    {
        $articles = Article::query()
            ->selectRaw('MONTH(created_at) as month_number')
            ->selectRaw('COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('total', 'month_number');

        $monthlyArticles = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyArticles[] = [
                'month' => now()->startOfYear()->month($month)->translatedFormat('M'),
                'total' => (int) ($articles[$month] ?? 0),
            ];
        }

        return $monthlyArticles;
    }

    public function getRecentPendingArticles(int $limit = 5): array
    {
        return Article::query()
            ->with(['user', 'category'])
            ->where('status', ArticleStatus::PENDING)
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function ($article) {
                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'cover_image' => $article->cover_image,
                    'author' => $article->user?->username,
                    'category' => $article->category?->name,
                    'created_at' => $article->created_at,
                ];
            })
            ->toArray();
    }

    // Dashboard Pengguna
    public function getUserArticleStatistics(int $userId): array
    {
        return [
            'total_articles' => Article::where('user_id', $userId)->count(),

            'pending_articles' => Article::where('user_id', $userId)
                ->where('status', ArticleStatus::PENDING)
                ->count(),

            'published_articles' => Article::where('user_id', $userId)
                ->where('status', ArticleStatus::PUBLISHED)
                ->count(),
        ];
    }

    public function getUserArticleStatus(int $userId): array
    {
        $statuses = Article::query()
            ->where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'published' => (int) ($statuses[ArticleStatus::PUBLISHED->value] ?? 0),
            'pending' => (int) ($statuses[ArticleStatus::PENDING->value] ?? 0),
            'rejected' => (int) ($statuses[ArticleStatus::REJECTED->value] ?? 0),
        ];
    }

    public function getRecentUserArticles(int $userId, int $limit = 3): array
    {
        return Article::query()
            ->with('category')
            ->where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function ($article) {
                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'cover_image' => $article->cover_image,
                    'category' => $article->category?->name,
                    'status' => $article->status?->value ?? $article->status,
                    'created_at' => $article->created_at,
                ];
            })
            ->toArray();
    }
}
