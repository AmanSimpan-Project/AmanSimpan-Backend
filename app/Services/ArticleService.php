<?php

namespace App\Services;

use App\Contracts\Interfaces\ArticleRepositoryInterface;
use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ArticleService
{
    protected ArticleRepositoryInterface $articleRepository;

    public function __construct(ArticleRepositoryInterface $articleRepository)
    {
        $this->articleRepository = $articleRepository;
    }

    public function getAllArticles(
        ?string $search = null,
        ?int $categoryId = null
    ): LengthAwarePaginator {
        return $this->articleRepository->getAllArticles(
            $search,
            $categoryId
        );
    }

    public function createArticle(array $articleDetails): Article
    {
        return $this->articleRepository->createArticle($articleDetails);
    }

    public function getArticleById(int $articleId): ?Article
    {
        return $this->articleRepository->getArticleById($articleId);
    }

    public function getArticlesByUserId(int $userId): LengthAwarePaginator
    {
        return $this->articleRepository->getArticlesByUserId($userId);
    }

    public function getUserArticleById(int $articleId, int $userId): ?Article
    {
        return $this->articleRepository->getUserArticleById($articleId, $userId);
    }

    public function getArticleForOwnershipCheck(int $articleId): ?Article
    {
        return $this->articleRepository->getArticleForOwnershipCheck($articleId);
    }

    public function updateRejectedArticle(
        int $articleId,
        int $userId,
        array $articleDetails
    ): ?Article {
        return $this->articleRepository->updateRejectedArticle(
            $articleId,
            $userId,
            $articleDetails
        );
    }

    public function deleteUserArticle(int $articleId, int $userId): bool
    {
        return $this->articleRepository->deleteUserArticle($articleId, $userId);
    }

    public function getPendingArticles(int $perPage = 10): LengthAwarePaginator
    {
        return $this->articleRepository->getPendingArticles($perPage);
    }

    public function getPendingArticleById(int $articleId): ?Article
    {
        return $this->articleRepository->getPendingArticleById($articleId);
    }

    public function moderateArticle(
        int $articleId,
        int $adminId,
        ArticleStatus $status,
        ?string $rejectionReason = null
    ): ?Article {
        return $this->articleRepository->moderateArticle(
            $articleId,
            $adminId,
            $status,
            $rejectionReason
        );
    }

    public function getLatestPublishedArticles(int $limit = 3)
    {
        return $this->articleRepository
            ->getLatestPublishedArticles($limit);
    }

    public function getOtherPublishedArticles(
        int $excludeId,
        int $limit = 3
    ) {
        return $this->articleRepository
            ->getOtherPublishedArticles($excludeId, $limit);
    }
}
