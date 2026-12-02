<?php
namespace controllers;

use views\view;
use models\Status;

class StatusController
{
    private $view;
    private $statusModel;

    public function __construct($pdo)
    {
        $this->view = new view('views');
        $this->statusModel = new Status($pdo);
    }

    public function index() 
    {
        $statuses = $this->statusModel->getAll();
        $this->view->renderPage('status_list.php', ['statuses' => $statuses]);
    }

    public function add() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->statusModel->insert(['name' => $_POST['name']]);
            header('Location: ' . BASE_URL . 'index.php?route=statuses'); 
            exit;
        }
        $this->view->renderPage('status_add.php');
    }

    public function edit($id) 
    {
        $status = $this->statusModel->getById($id);
        if (!$status) die("Статус не найден");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->statusModel->update($id, ['name' => $_POST['name']]);
            header('Location: ' . BASE_URL . 'index.php?route=statuses'); 
            exit;
        }
        $this->view->renderPage('status_edit.php', ['status' => $status]);
    }

    public function delete($id) 
    {
        // проверка на связи, чтобы не удалять
        if ($this->statusModel->isReferenced($id)) {
            die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                    <h2 style='color:red;'>Ошибка!</h2>
                    <p>Невозможно удалить статус, так как он присвоен детям.</p>
                    <a href='" . BASE_URL . "index.php?route=statuses'>Вернуться назад</a>
                 </div>");
        }
        $this->statusModel->delete($id);
        header('Location: ' . BASE_URL . 'index.php?route=statuses'); 
        exit;
    }
}