<?php

class ArticleController
{
    private $service;

    public function __construct($service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $heading = 'All articles';
        $articles = $this->service->getAllArticles();
        require 'Views/list.php';
    }

    public function show()
    {
        $id = $_GET['id'] ?? 0;
        $article = $this->service->getArticleById($id);

        if ($article === null) {
            http_response_code(404);
            require 'Views/404.php';
            return;
        }

        require 'Views/show.php';
    }

    public function category()
    {
        $id = $_GET['id'] ?? 0;
        $category = $this->service->getCategoryById($id);

        if ($category === null) {
            http_response_code(404);
            require 'Views/404.php';
            return;
        }

        $heading = 'Category: ' . $category->name;
        $articles = $this->service->getArticlesByCategory($id);
        require 'Views/list.php';
    }
}
