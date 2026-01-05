<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/response.php";

$data = json_decode(file_get_contents("php://input"));
$db = (new Database())->connect();

$password = password_hash($data->password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (name,email,password) VALUES (?,?,?)";
$stmt = $db->prepare($query);

if($stmt->execute([$data->name,$data->email,$password])){
    echo json_encode(["message"=>"User registered"]);
}else{
    echo json_encode(["message"=>"Failed"]);
}
