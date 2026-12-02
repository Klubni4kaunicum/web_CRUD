<?php

namespace models;

class Country
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM countries");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM countries WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO countries (name) VALUES (:name)");
        return $stmt->execute(['name' => $data['name']]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE countries SET name = :name WHERE id = :id");
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM countries WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function isReferenced($id)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM children WHERE country_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() > 0; 
    }
}