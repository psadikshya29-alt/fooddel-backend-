<?php
require_once "../../core/headers.php";
require_once  "../../config/database.php";
require_once  "../../core/response.php";

session_start();

$data = json_decode(file_get_contents("php://input"));
$db = (new Database())->connect();

$stmt = $db->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$data->email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($data->password, $user['password'])) {

    $_SESSION['user'] = [
        "id" => $user['id'],
        "name" => $user['name'],
        "role" => $user['role']
    ];

    successResponse("Login successful", $_SESSION['user']);

} else {
    errorResponse("Invalid email or password");
}
