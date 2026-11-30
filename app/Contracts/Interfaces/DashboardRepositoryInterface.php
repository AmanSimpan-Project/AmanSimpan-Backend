<?php

namespace App\Contracts\Interfaces;

interface DashboardRepositoryInterface
{
    public function getArticleStatistics(): array;

    public function getMonthlyArticles(): array;

    public function getRecentPendingArticles(int $limit = 5): array;

    public function getUserArticleStatistics(int $userId): array;

    public function getUserArticleStatus(int $userId): array;

    public function getRecentUserArticles(int $userId, int $limit = 3): array;
}
