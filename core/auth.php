<?php
include_once __DIR__ . "/../config/database.php";
include_once "response.php";

session_start();

function checkAuth() {
    if (!isset($_SESSION['user'])) {
        errorResponse("Unauthorized access");
    }
}

function isAdmin() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        errorResponse("Admin access only");
    }
}
