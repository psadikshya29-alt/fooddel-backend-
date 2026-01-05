<?php
class Category {
    private $conn;
    private $table = "categories";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($name) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (name) VALUES (?)"
        );
        return $stmt->execute([$name]);
    }

    public function readAll() {
        $stmt = $this->conn->query(
            "SELECT * FROM {$this->table}"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $name) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET name=? WHERE id=?"
        );
        return $stmt->execute([$name, $id]);
    }
}
