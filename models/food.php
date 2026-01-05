<?php
class Food {
    private $conn;
    private $table = "foods";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($category_id, $name, $price, $image) {
        $query = "INSERT INTO {$this->table}
                  (category_id,name,price,image)
                  VALUES (?,?,?,?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$category_id, $name, $price, $image]);
    }

    public function readAll() {
        $query = "SELECT foods.*, categories.name AS category
                  FROM foods
                  JOIN categories ON foods.category_id = categories.id";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $category_id, $name, $price, $image = null) {
        if ($image) {
            $query = "UPDATE {$this->table}
                      SET category_id=?, name=?, price=?, image=?
                      WHERE id=?";
            $params = [$category_id, $name, $price, $image, $id];
        } else {
            $query = "UPDATE {$this->table}
                      SET category_id=?, name=?, price=?
                      WHERE id=?";
            $params = [$category_id, $name, $price, $id];
        }

        $stmt = $this->conn->prepare($query);
        return $stmt->execute($params);
    }
}
