<?php
require_once "../../core/headers.php";
require_once  "../../config/database.php";
require_once  "../../core/response.php";
require_once "../../models/order.php";

checkAuth(); // 🔒 user must be logged in

$data = json_decode(file_get_contents("php://input"));
$db = (new Database())->connect();

$stmt = $db->prepare("INSERT INTO orders (user_id,total,status) VALUES (?,?,?)");
$stmt->execute([$data->user_id,$data->total,"pending"]);

$order_id = $db->lastInsertId();

foreach($data->items as $item){
    $q = $db->prepare(
        "INSERT INTO order_items (order_id,food_id,quantity,price)
         VALUES (?,?,?,?)"
    );
    $q->execute([
        $order_id,
        $item->food_id,
        $item->quantity,
        $item->price
    ]);
}

echo json_encode(["message"=>"Order placed"]);
