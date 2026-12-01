<?php

namespace App\Contracts\Interfaces;

use App\Enums\ArticleStatus;

interface ArticleRepositoryInterface
{
    public function getAllArticles();

    public function createArticle(array $articleDetails);

    public function getArticleById(int $articleId);

    public function getArticlesByUserId(int $userId);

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

}
