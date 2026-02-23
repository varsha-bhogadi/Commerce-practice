<?php
$host = "127.0.0.1";
$user = "varsha";
$pass = "@sRi186201";
$db = "product_search_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed"]);
    exit;
}
$conn->set_charset("utf8mb4");