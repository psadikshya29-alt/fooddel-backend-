<?php
include "../../config/database.php";
include "../../core/headers.php";

$db = (new Database())->connect();

$sql = "SELECT foods.*, categories.name AS category
        FROM foods JOIN categories ON foods.category_id = categories.id";

$stmt = $db->query($sql);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
