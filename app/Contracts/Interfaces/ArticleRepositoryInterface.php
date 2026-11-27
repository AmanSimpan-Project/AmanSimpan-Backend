<?php

namespace App\Contracts\Interfaces;

use App\Enums\ArticleStatus;

interface ArticleRepositoryInterface
{
    public function getAllArticles();

    public function createArticle(array $articleDetails);

    public function getArticleById(int $articleId);

    public function getPendingArticles(int $perPage = 10);

    public function getPendingArticleById(int $articleId);

    public function moderateArticle(
        int $articleId,
        int $adminId,
        ArticleStatus $status,
        ?string $rejectionReason = null
    );

}
