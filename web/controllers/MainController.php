<?php

namespace controllers;

use views\view;

class MainController
{
    private $main_view;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->main_view = new view('views');
    }

    public function index() {
        $this->main_view->renderPage('home.php');
    }
}