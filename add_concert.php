<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $concert_name = $_POST['concert_name'];
    $concert_date = $_POST['concert_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $description = $_POST['description'];
    $venue = $_POST['venue'];

    // แปลงเวลาให้ถูกต้อง
    $start_time = date("H:i:s", strtotime($start_time));
    $end_time = date("H:i:s", strtotime($end_time));

    // การจัดการไฟล์ภาพ
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["ticket_imgfile"]["name"]);
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // ตรวจสอบประเภทไฟล์
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($file_type, $allowed_types)) {
        echo "<script>alert('ประเภทไฟล์ไม่รองรับ'); window.location.href = 'admin.php';</script>";
        exit();
    }

    // อัปโหลดไฟล์
    if (!move_uploaded_file($_FILES["ticket_imgfile"]["tmp_name"], $target_file)) {
        echo "<script>alert('ไม่สามารถอัปโหลดไฟล์ได้'); window.location.href = 'admin.php';</script>";
        exit();
    }

    // ใช้ Prepared Statement
    $stmt = $conn->prepare("INSERT INTO concerts (concert_name, concert_date, start_time, end_time, description, venue, img_concert)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $concert_name, $concert_date, $start_time, $end_time, $description, $venue, $target_file);

    // ดำเนินการคำสั่ง SQL
    if ($stmt->execute()) {
        echo "<script>alert('เพิ่มข้อมูลคอนเสิร์ตใหม่สำเร็จ'); window.location.href = 'admin.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . json_encode($stmt->error) . "'); window.location.href = 'admin.php';</script>";
    }

    // ปิด Statement
    $stmt->close();
}

// ปิดการเชื่อมต่อฐานข้อมูล
$conn->close();
?>
