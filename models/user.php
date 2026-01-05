<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($name, $email, $password) {
        $query = "INSERT INTO {$this->table} (name,email,password) VALUES (?,?,?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$name, $email, $password]);
    }

    public function login($email) {
        $query = "SELECT * FROM {$this->table} WHERE email=?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare(
            "SELECT id,name,email,role FROM {$this->table} WHERE id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
