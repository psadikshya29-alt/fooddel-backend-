<?php
include "../../config/database.php";
include "../../core/headers.php";

$db = (new Database())->connect();
$stmt = $db->query("SELECT * FROM categories");

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
