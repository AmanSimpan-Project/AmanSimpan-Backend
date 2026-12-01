<?php

namespace App\Services;

use App\Contracts\Interfaces\ArticleRepositoryInterface;
use App\Enums\ArticleStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ArticleService
{
    protected ArticleRepositoryInterface $articleRepository;

    public function __construct(ArticleRepositoryInterface $articleRepository)
    {
        $this->articleRepository = $articleRepository;
    }

    public function getAllArticles()
    {
        return $this->articleRepository->getAllArticles();
    }

    public function createArticle(array $articleDetails)
    {
        return $this->articleRepository->createArticle($articleDetails);
    }

    public function getArticleById(int $articleId)
    {
        return $this->articleRepository->getArticleById($articleId);
    }

    public function getArticlesByUserId(int $userId)
    {
        return $this->articleRepository->getArticlesByUserId($userId);
    }

    public function getUserArticleById(int $articleId, int $userId)
    {
        return $this->articleRepository->getUserArticleById($articleId, $userId);
    }

    public function getArticleForOwnershipCheck(int $articleId)
    {
        return $this->articleRepository->getArticleForOwnershipCheck($articleId);
    }

    public function updateRejectedArticle(
        int $articleId,
        int $userId,
        array $articleDetails
    ) {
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

    public function getPendingArticleById(int $articleId)
    {
        return $this->articleRepository->getPendingArticleById($articleId);
    }

    public function moderateArticle(
        int $articleId,
        int $adminId,
        ArticleStatus $status,
        ?string $rejectionReason = null
    ) {
        return $this->articleRepository->moderateArticle(
            $articleId,
            $adminId,
            $status,
            $rejectionReason
        );
    }
}
