<?php

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", ""); 
define("DB_NAME", "m1_demo");

function db() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_errno) {
        http_response_code(500);
        echo json_encode(["success" => false, "error" => $conn->connect_error]);
        exit;
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
