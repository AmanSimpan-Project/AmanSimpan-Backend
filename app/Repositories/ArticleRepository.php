<?php

namespace App\Repositories;

use App\Contracts\Interfaces\ArticleRepositoryInterface;
use App\Models\Article;

class ArticleRepository implements ArticleRepositoryInterface
{
    public function getAllArticles()
    {
        return Article::with(['user', 'category'])
            ->latest()
            ->get();
    }

    public function createArticle(array $articleDetails)
    {
        return Article::create($articleDetails);
    }

    public function getArticleById(int $articleId)
    {
        return Article::with(['user', 'category'])->find($articleId);
    }
}
