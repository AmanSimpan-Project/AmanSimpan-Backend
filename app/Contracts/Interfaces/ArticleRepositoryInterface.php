<?php

namespace App\Contracts\Interfaces;

interface ArticleRepositoryInterface
{
    public function getAllArticles();

    public function createArticle(array $articleDetails);

    public function getArticleById(int $articleId);
}
