<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $concert_id = $_POST['concert_id'];

    if (!empty($concert_id) && is_numeric($concert_id)) {
        // ใช้ Prepared Statement เพื่อป้องกัน SQL Injection
        $stmt = $conn->prepare("UPDATE concerts SET del_concert = 1 WHERE concert_id = ?");
        $stmt->bind_param("i", $concert_id);

        if ($stmt->execute()) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "error" => "ไม่สามารถลบข้อมูลได้"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "error" => "ID ไม่ถูกต้อง"]);
    }
}

$conn->close();
?>
