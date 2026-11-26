<?php

namespace App\Repositories;

use App\Contracts\Interfaces\ArticleRepositoryInterface;
use App\Enums\ArticleStatus;
use App\Models\Article;

class ArticleRepository implements ArticleRepositoryInterface
{
    public function getAllArticles()
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->latest()
            ->get();
    }

    public function createArticle(array $articleDetails)
    {
        $userId = $articleDetails['user_id'] ?? null;
        unset($articleDetails['user_id']);

        $article = new Article($articleDetails);

        if ($userId !== null) {
            $article->user()->associate($userId);
        }

        $article->save();

        return $article;
    }

    public function getArticleById(int $articleId)
    {
        return Article::with(['user', 'category'])
            ->where('status', ArticleStatus::PUBLISHED->value)
            ->find($articleId);
    }
}
