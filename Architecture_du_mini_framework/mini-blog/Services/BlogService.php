<?php

class BlogService
{
    private $articles = [];
    private $categories = [];

    public function __construct()
    {
        $php = new Category(1, 'PHP');
        $html = new Category(2, 'HTML');

        $this->categories = [$php, $html];

        $this->articles = [
            new Article(1, 'Hello PHP', 'PHP runs on the server.', $php),
            new Article(2, 'What is MVC?', 'MVC separates the code into layers.', $php),
            new Article(3, 'HTML basics', 'HTML builds the structure of a page.', $html),
        ];
    }

    public function getAllArticles()
    {
        return array_reverse($this->articles);
    }

    public function getArticleById($id)
    {
        foreach ($this->articles as $article) {
            if ($article->id == $id) {
                return $article;
            }
        }

        return null;
    }

    public function getCategoryById($id)
    {
        foreach ($this->categories as $category) {
            if ($category->id == $id) {
                return $category;
            }
        }

        return null;
    }

    public function getArticlesByCategory($categoryId)
    {
        $result = [];

        foreach ($this->getAllArticles() as $article) {
            if ($article->category->id == $categoryId) {
                $result[] = $article;
            }
        }

        return $result;
    }
}
