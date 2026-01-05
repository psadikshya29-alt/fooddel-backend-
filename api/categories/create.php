<?php
require_once "../../core/headers.php";
require_once  "../../config/database.php";
require_once  "../../core/response.php";
require_once "../../models/Category.php";

$data = json_decode(file_get_contents("php://input"));
$db = (new Database())->connect();

$category = new Category($db);

if ($category->create($data->name)) {
    successResponse("Category added");
} else {
    errorResponse("Failed to add category");
}
