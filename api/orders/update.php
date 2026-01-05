<?php
include "../../config/database.php";
include "../../core/headers.php";

$data = json_decode(file_get_contents("php://input"));
$db = (new Database())->connect();

$query = "UPDATE orders SET status=? WHERE id=?";
$stmt = $db->prepare($query);

if ($stmt->execute([$data->status, $data->id])) {
    echo json_encode(["message" => "Order status updated"]);
} else {
    echo json_encode(["message" => "Update failed"]);
}
