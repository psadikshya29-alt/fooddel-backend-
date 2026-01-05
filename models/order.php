<?php
class Order {
    private $conn;
    private $table = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $total) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (user_id,total,status)
             VALUES (?,?,?)"
        );
        $stmt->execute([$user_id, $total, "pending"]);
        return $this->conn->lastInsertId();
    }

    public function readAll() {
        $stmt = $this->conn->query(
            "SELECT * FROM {$this->table}"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET status=? WHERE id=?"
        );
        return $stmt->execute([$status, $id]);
    }
}
