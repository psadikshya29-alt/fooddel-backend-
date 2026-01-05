<?php
include "../../config/database.php";
include "../../core/headers.php";

$db = (new Database())->connect();

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$category_id = $_POST['category_id'];

// Check if new image is uploaded
if (!empty($_FILES['image']['name'])) {

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../../uploads/foods/" . $image);

    $query = "UPDATE foods 
              SET category_id=?, name=?, price=?, image=? 
              WHERE id=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$category_id, $name, $price, $image, $id]);

} else {

    $query = "UPDATE foods 
              SET category_id=?, name=?, price=? 
              WHERE id=?";
    $stmt = $db->prepare($query);
    $stmt->execute([$category_id, $name, $price, $id]);
}

echo json_encode(["message" => "Food updated successfully"]);
