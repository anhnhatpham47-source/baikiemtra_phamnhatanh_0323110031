<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "qlbanhang";   // <<< ĐÚNG THEO BẠN NÓI

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Lỗi kết nối DB: " . $conn->connect_error);
}

$conn->set_charset("utf8");
