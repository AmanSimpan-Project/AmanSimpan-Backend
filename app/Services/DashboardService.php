<?php

namespace App\Services;

use App\Contracts\Interfaces\DashboardRepositoryInterface;

class DashboardService
{
    protected DashboardRepositoryInterface $dashboardRepository;

    public function __construct(
        DashboardRepositoryInterface $dashboardRepository
    ) {
        $this->dashboardRepository = $dashboardRepository;
    }

    public function getAdminDashboard(): array
    {
        return [
            'statistics' => $this->dashboardRepository->getArticleStatistics(),
            'monthly_articles' => $this->dashboardRepository->getMonthlyArticles(),
            'recent_pending_articles' => $this->dashboardRepository->getRecentPendingArticles(),
        ];
    }

    public function getUserDashboard(int $userId): array
    {
        return [
            'statistics' => $this->dashboardRepository->getUserArticleStatistics($userId),
            'article_status' => $this->dashboardRepository->getUserArticleStatus($userId),
            'recent_articles' => $this->dashboardRepository->getRecentUserArticles($userId),
        ];
    }
}
