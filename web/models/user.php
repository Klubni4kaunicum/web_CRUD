<?php

namespace models;

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY id DESC");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $sql = "INSERT INTO users (email, fullname, birth_date, address, password_hash) 
                VALUES (:email, :fullname, :birth_date, :address, :password_hash)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'email' => $data['email'],
            'fullname' => $data['fullname'],
            'birth_date' => $data['birth_date'],
            'address' => $data['address'],
            'password_hash' => $data['password_hash']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE users 
                SET email = :email, 
                    fullname = :fullname, 
                    birth_date = :birth_date, 
                    address = :address,
                    password_hash = :password_hash
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function isReferenced($id)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM children WHERE adopter_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() > 0; 
    }
}