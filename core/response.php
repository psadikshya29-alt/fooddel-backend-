<?php

function successResponse($message, $data = null) {
    echo json_encode([
        "status" => true,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

function errorResponse($message) {
    echo json_encode([
        "status" => false,
        "message" => $message
    ]);
    exit;
}
