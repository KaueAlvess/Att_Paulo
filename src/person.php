<?php
class Person {
    private $db;
    public function __construct(DB $db) {
        $this->db = $db->pdo();
    }
    public function all() {
        $stmt = $this->db->query('SELECT * FROM pessoas ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find($id) {
        $stmt = $this->db->prepare('SELECT * FROM pessoas WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function create($name, $age, $photo = null) {
        $stmt = $this->db->prepare('INSERT INTO pessoas (name, age, photo) VALUES (:name, :age, :photo)');
        $stmt->execute([':name' => $name, ':age' => $age, ':photo' => $photo]);
    }
    public function update($id, $name, $age, $photo = null) {
        if ($photo === null) {
            $stmt = $this->db->prepare('UPDATE pessoas SET name = :name, age = :age WHERE id = :id');
            $stmt->execute([':name' => $name, ':age' => $age, ':id' => $id]);
        } else {
            $stmt = $this->db->prepare('UPDATE pessoas SET name = :name, age = :age, photo = :photo WHERE id = :id');
            $stmt->execute([':name' => $name, ':age' => $age, ':photo' => $photo, ':id' => $id]);
        }
    }
    public function delete($id) {
        $stmt = $this->db->prepare('DELETE FROM pessoas WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
