<?php
$servername = "localhost";
$username = "meg";
$password = "1234"; 
$dbname = "concert_db1";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่าภาษาให้รองรับภาษาไทย
$conn->set_charset("utf8mb4");
?>
