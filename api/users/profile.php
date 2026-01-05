<?php
require_once "../../core/headers.php";
require_once "../../core/auth.php";
require_once "../../core/response.php";
require_once "../../config/database.php";
require_once "../../models/User.php";

checkAuth();

$db = (new Database())->connect();
$userModel = new User($db);

$userId = $_SESSION['user']['id'];
$user = $userModel->getById($userId);

if ($user) {
    successResponse("User profile fetched", $user);
} else {
    errorResponse("User not found");
}
