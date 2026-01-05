<?php
include "../../config/database.php";
include "../../core/headers.php";

$db = (new Database())->connect();
$stmt = $db->query("SELECT * FROM orders");

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
