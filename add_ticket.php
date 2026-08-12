<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connection.php';

// ตรวจสอบการรับค่า POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['concert_id'], $_POST['ticket_type'], $_POST['price'], $_POST['available_quantity'])) {
        die(json_encode(["status" => "error", "message" => "ข้อมูลไม่ครบ"]));
    }

    $concert_id = intval($_POST['concert_id']);
    $ticket_type = trim($_POST['ticket_type']);
    $price = floatval($_POST['price']);
    $available_quantity = intval($_POST['available_quantity']);

    // ตรวจสอบว่าค่าที่รับมาไม่เป็นค่าว่าง
    if ($concert_id == 0 || empty($ticket_type) || $price <= 0 || $available_quantity <= 0) {
        die(json_encode(["status" => "error", "message" => "ข้อมูลไม่ถูกต้อง"]));
    }

    // ใช้ Prepared Statement เพื่อความปลอดภัย
    $sql = "INSERT INTO tickets (concert_id, ticket_type, price, available_quantity) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die(json_encode(["status" => "error", "message" => "SQL Error: " . $conn->error]));
    }

    $stmt->bind_param("isdi", $concert_id, $ticket_type, $price, $available_quantity);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "เพิ่มตั๋วสำเร็จ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการเพิ่มตั๋ว: " . $stmt->error]);
    }

    $stmt->close();
}

$conn->close();
?>
