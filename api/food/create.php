<?php
require_once "../../core/headers.php";
require_once  "../../config/database.php";
require_once  "../../core/response.php";
require_once "../../models/food.php";


isAdmin(); // 🔒 only admin can add food

$db = (new Database())->connect();

$name = $_POST['name'];
$price = $_POST['price'];
$category_id = $_POST['category_id'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp, "../../uploads/foods/".$image);

$stmt = $db->prepare(
    "INSERT INTO foods (category_id,name,price,image) VALUES (?,?,?,?)"
);
$stmt->execute([$category_id,$name,$price,$image]);

echo json_encode(["message"=>"Food added"]);
