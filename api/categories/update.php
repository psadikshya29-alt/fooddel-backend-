<?php
include "../../config/database.php";
include "../../core/headers.php";

$data = json_decode(file_get_contents("php://input"));
$db = (new Database())->connect();

$query = "UPDATE categories SET name = ? WHERE id = ?";
$stmt = $db->prepare($query);

if ($stmt->execute([$data->name, $data->id])) {
    echo json_encode(["message" => "Category updated successfully"]);
} else {
    echo json_encode(["message" => "Category update failed"]);
}
