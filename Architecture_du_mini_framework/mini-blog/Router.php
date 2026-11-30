<?php

class Router
{
    private $routes = [];

    public function add($page, $controller, $method)
    {
        $this->routes[$page] = [$controller, $method];
    }

    public function run()
    {
        $page = $_GET['page'] ?? 'home';

        if (isset($this->routes[$page])) {
            $controller = $this->routes[$page][0];
            $method = $this->routes[$page][1];
            $controller->$method();
            return;
        }

        http_response_code(404);
        require 'Views/404.php';
    }
}
