<?php

namespace controllers;

use views\view;
use models\User;

class UserController
{
    private $view;
    private $userModel;

    public function __construct($pdo)
    {
        $this->view = new view('views');
        $this->userModel = new User($pdo);
    }
    // вывод всех юзеров(усыновителей)
    public function index()
    {
        $users = $this->userModel->getAll();
        $this->view->renderPage('user_list.php', ['users' => $users]);
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $data = [
                'email' => $_POST['email'],
                'fullname' => $_POST['fullname'],
                'birth_date' => $_POST['birth_date'],
                'address' => $_POST['address'],
                'password_hash' => $passwordHash 
            ];

            $this->userModel->insert($data);
            header('Location: ' . BASE_URL . 'index.php?route=users');
            exit;
        }

        $this->view->renderPage('user_add.php');
    }

    public function edit($id)
    {
        $user = $this->userModel->getById($id);
        
        if (!$user) {
            die("Пользователь с ID $id не найден");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (!empty($_POST['password'])) {
                $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            } 
            else {
                $passwordHash = $user['password_hash'];
            }

            $data = [
                'email' => $_POST['email'],
                'fullname' => $_POST['fullname'],
                'birth_date' => $_POST['birth_date'],
                'address' => $_POST['address'],
                'password_hash' => $passwordHash
            ];

            $this->userModel->update($id, $data);
            header('Location: ' . BASE_URL . 'index.php?route=users');
            exit;
        }

        $this->view->renderPage('user_edit.php', ['user' => $user]);
    }

    public function delete($id)
    {
        //проверка на наличие связей, чтобы не удалять
        if ($this->userModel->isReferenced($id)) {
            die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                    <h2 style='color:red;'>Ошибка!</h2>
                    <p>Невозможно удалить пользователя, так как за ним закреплены анкеты детей.</p>
                    <a href='" . BASE_URL . "index.php?route=users'>Вернуться назад</a>
                 </div>");
        }

        $this->userModel->delete($id);
        header('Location: ' . BASE_URL . 'index.php?route=users');
        exit;
    }
}