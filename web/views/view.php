<?php

namespace views;

class view
{
    private $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }
    // обобщенный вывода страниц
    public function renderPage(string $template, array $vars = [])
    {
        extract($vars); // превращаем ключи в пременные для работы с ними на страницах
        $filePath = __DIR__ . '/../' . $this->path . '/' . $template;
        require_once $filePath;
    }
}