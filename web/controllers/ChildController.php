<?php

namespace controllers;

use views\view;
use models\Child;

class ChildController
{
    private $view;
    private $childModel;

    public function __construct($pdo)
    {
        $this->view = new view('views');
        $this->childModel = new Child($pdo);
    }
    // базовая страница со всеми детьми
    public function index()
    {
        $children = $this->childModel->getAll();
        $this->view->renderPage('children_list.php', ['children' => $children]);
    }
    
    public function add()
    {
        // если нужно сохранить данные на сервер
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $photoPath = '';
            // обработка фотографии с сохранением в нужной папке
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../inc/image/';
                $filename = time() . '_' . basename($_FILES['photo']['name']);
                $uploadFile = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {
                    $photoPath = 'inc/image/' . $filename; 
                }
            }

            $data = [
                'full_name' => $_POST['full_name'],
                'birth_date' => $_POST['birth_date'],
                'biography' => $_POST['biography'],
                'country_id' => $_POST['country_id'],
                'status_id' => $_POST['status_id'],
                'format_id' => $_POST['format_id'],
                'adopter_id' => !empty($_POST['adopter_id']) ? $_POST['adopter_id'] : null,
                'photo' => $photoPath 
            ];
            
            if (!empty($_POST['adopter_id'])) {
                $data['status_id'] = 2; 
            }

            $this->childModel->insert($data);
            // переходим насильно на базовую страничку, чтобы избежать проблем с POST
            header('Location: ' . BASE_URL . 'index.php?route=children');
            exit;
        }

        //если GET-запрос
        $countries = $this->childModel->getAllCountries();
        $statuses = $this->childModel->getAllStatuses();
        $formats = $this->childModel->getAllFormats();
        $users = $this->childModel->getAllUsers();

        $this->view->renderPage('child_add.php', [
            'countries' => $countries,
            'statuses' => $statuses,
            'formats' => $formats,
            'users' => $users
        ]);
    }

    public function edit($id)
    {
        $child = $this->childModel->getById($id);

        if (!$child) {
            die("Ребенок с ID $id не существует");
        }
        // аналогичное требование сохранить запрос на сервере
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $photoPath = $child['photo']; 
            // аналогичная обработка фотографии
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../inc/image/';
                $filename = time() . '_' . basename($_FILES['photo']['name']);
                $uploadFile = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {
                    $photoPath = 'inc/image/' . $filename;
                }
            }

            $data = [
                'full_name' => $_POST['full_name'],
                'birth_date' => $_POST['birth_date'],
                'biography' => $_POST['biography'],
                'country_id' => $_POST['country_id'],
                'status_id' => $_POST['status_id'],
                'format_id' => $_POST['format_id'],
                'adopter_id' => !empty($_POST['adopter_id']) ? $_POST['adopter_id'] : null,
                'photo' => $photoPath
            ];

            if (!empty($_POST['adopter_id'])) {
                $data['status_id'] = 2; 
            }

            $this->childModel->update($id, $data);
            header('Location: ' . BASE_URL . 'index.php?route=children');
            exit;
        }

        $countries = $this->childModel->getAllCountries();
        $statuses = $this->childModel->getAllStatuses();
        $formats = $this->childModel->getAllFormats();
        $users = $this->childModel->getAllUsers();

        $this->view->renderPage('child_edit.php', [
            'child' => $child,
            'countries' => $countries,
            'statuses' => $statuses,
            'formats' => $formats,
            'users' => $users
        ]);
    }

    public function delete($id)
    {
        $this->childModel->delete($id); 
        header('Location: ' . BASE_URL . 'index.php?route=children');
        exit;
    }
}