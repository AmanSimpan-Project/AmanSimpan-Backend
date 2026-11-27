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
