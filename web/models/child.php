<?php

namespace models;

class Child
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT children.*, countries.name as country_name, statuses.name as status_name, users.fullname as adopter_name
                FROM children 
                LEFT JOIN countries ON children.country_id = countries.id 
                LEFT JOIN statuses ON children.status_id = statuses.id
                LEFT JOIN users ON children.adopter_id = users.id
                ORDER BY children.id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllCountries()
    {
        $stmt = $this->pdo->query("SELECT id, name FROM countries ORDER BY name");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllStatuses()
    {
        $stmt = $this->pdo->query("SELECT id, name FROM statuses ORDER BY id");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllFormats()
    {
        $stmt = $this->pdo->query("SELECT id, name FROM formats ORDER BY id");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllUsers()
    {
        $stmt = $this->pdo->query("SELECT id, fullname FROM users ORDER BY fullname");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $sql = "INSERT INTO children (full_name, birth_date, biography, photo, country_id, status_id, format_id, adopter_id) 
                VALUES (:full_name, :birth_date, :biography, :photo, :country_id, :status_id, :format_id, :adopter_id)";
        
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'birth_date' => $data['birth_date'],
            'biography' => $data['biography'],
            'photo' => $data['photo'],
            'country_id' => $data['country_id'] ?? null,
            'status_id' => $data['status_id'] ?? null,
            'format_id' => $data['format_id'] ?? null,
            'adopter_id' => $data['adopter_id'] ?? null
        ]);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM children WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE children 
                SET full_name = :full_name, 
                    birth_date = :birth_date, 
                    biography = :biography, 
                    photo = :photo, 
                    country_id = :country_id, 
                    status_id = :status_id, 
                    format_id = :format_id,
                    adopter_id = :adopter_id
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $data['id'] = $id; 
        
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM children WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}