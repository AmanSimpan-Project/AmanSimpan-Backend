<?php

namespace App\Contracts\Interfaces;

use App\Enums\ArticleStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ArticleRepositoryInterface
{
    public function getAllArticles(
        ?string $search = null,
        ?int $categoryId = null
    ): LengthAwarePaginator;

    public function createArticle(array $articleDetails);

    public function getArticleById(int $articleId);

    public function getArticlesByUserId(int $userId): LengthAwarePaginator;

    public function getUserArticleById(int $articleId, int $userId);

    public function getArticleForOwnershipCheck(int $articleId);

    public function updateRejectedArticle(
        int $articleId,
        int $userId,
        array $articleDetails
    );

    public function deleteUserArticle(int $articleId, int $userId): bool;

    public function getPendingArticles(int $perPage = 10);

    public function getPendingArticleById(int $articleId);

    public function moderateArticle(
        int $articleId,
        int $adminId,
        ArticleStatus $status,
        ?string $rejectionReason = null
    );

    public function getLatestPublishedArticles(int $limit = 3);

    public function getOtherPublishedArticles(
        int $excludeId,
        int $limit = 3
    );

}
