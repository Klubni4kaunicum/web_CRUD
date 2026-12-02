<?php

namespace controllers;

use views\view;
use models\Country;

class CountryController
{
    private $view;
    private $countryModel;

    public function __construct($pdo)
    {
        $this->view = new view('views');
        $this->countryModel = new Country($pdo);
    }

    public function index()
    {
        $countries = $this->countryModel->getAll();
        $this->view->renderPage('country_list.php', ['countries' => $countries]);
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = ['name' => $_POST['name']];
            $this->countryModel->insert($data);
            
            header('Location: ' . BASE_URL . 'index.php?route=countries');
            exit;
        }

        $this->view->renderPage('country_add.php');
    }

    public function edit($id)
    {
        $country = $this->countryModel->getById($id);
        
        if (!$country) {
            die("Страна с ID $id не найдена");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = ['name' => $_POST['name']];
            $this->countryModel->update($id, $data);
            
            header('Location: ' . BASE_URL . 'index.php?route=countries');
            exit;
        }

        $this->view->renderPage('country_edit.php', ['country' => $country]);
    }

    public function delete($id)
    {
        if ($this->countryModel->isReferenced($id)) {
            die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                    <h2 style='color:red;'>Ошибка!</h2>
                    <p>Невозможно удалить страну, так как в ней есть дети.</p>
                    <a href='" . BASE_URL . "index.php?route=countries'>Вернуться назад</a>
                 </div>");
        }

        $this->countryModel->delete($id);
        header('Location: ' . BASE_URL . 'index.php?route=countries');
        exit;
    }
}