<?php

class Article
{
    public $id;
    public $title;
    public $content;
    public $category;

    public function __construct($id, $title, $content, $category)
    {
        $this->id = $id;
        $this->title = $title;
        $this->content = $content;
        $this->category = $category;
    }
}
