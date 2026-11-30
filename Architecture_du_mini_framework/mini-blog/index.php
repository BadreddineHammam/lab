<?php

require 'Models/Category.php';
require 'Models/Article.php';
require 'Services/BlogService.php';
require 'Controllers/ArticleController.php';
require 'Router.php';

$service = new BlogService();
$controller = new ArticleController($service);
$router = new Router();

$router->add('home', $controller, 'index');
$router->add('article', $controller, 'show');
$router->add('category', $controller, 'category');

$router->run();
