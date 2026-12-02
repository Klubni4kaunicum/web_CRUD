<?php

namespace controllers;

use views\view;
use models\Format;

class FormatController
{
    private $view;
    private $formatModel;

    public function __construct($pdo)
    {
        $this->view = new view('views');
        $this->formatModel = new Format($pdo);
    }

    public function index()
    {
        $formats = $this->formatModel->getAll();
        $this->view->renderPage('format_list.php', ['formats' => $formats]);
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = ['name' => $_POST['name']];
            $this->formatModel->insert($data);
            header('Location: ' . BASE_URL . 'index.php?route=formats');
            exit;
        }
        $this->view->renderPage('format_add.php');
    }

    public function edit($id)
    {
        $format = $this->formatModel->getById($id);
        if (!$format) die("Формат с ID $id не найден");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = ['name' => $_POST['name']];
            $this->formatModel->update($id, $data);
            header('Location: ' . BASE_URL . 'index.php?route=formats');
            exit;
        }
        $this->view->renderPage('format_edit.php', ['format' => $format]);
    }

    public function delete($id)
    {
        if ($this->formatModel->isReferenced($id)) {
            die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                    <h2 style='color:red;'>Ошибка!</h2>
                    <p>Невозможно удалить формат, так как он используется в анкетах детей.</p>
                    <a href='" . BASE_URL . "index.php?route=formats'>Вернуться назад</a>
                 </div>");
        }
        $this->formatModel->delete($id);
        header('Location: ' . BASE_URL . 'index.php?route=formats');
        exit;
    }
}