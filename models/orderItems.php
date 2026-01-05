<?php
class OrderItem {
    private $conn;
    private $table = "order_items";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($order_id, $food_id, $quantity, $price) {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table}
             (order_id,food_id,quantity,price)
             VALUES (?,?,?,?)"
        );
        return $stmt->execute([
            $order_id,
            $food_id,
            $quantity,
            $price
        ]);
    }
}
