<?php

namespace App\Services;

use App\Contracts\Interfaces\ArticleRepositoryInterface;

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
}
