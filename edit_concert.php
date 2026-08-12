<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connection.php';

// รับค่าจากฟอร์ม
$concert_id = $_POST['concert_id'] ?? null;
$concert_name = $_POST['concert_name'] ?? '';
$venue = $_POST['venue'] ?? '';
$concert_date = $_POST['concert_date'] ?? '';
$start_time = $_POST['start_time'] ?? '';
$end_time = $_POST['end_time'] ?? '';
$description = $_POST['description'] ?? '';

if (!$concert_id) {
    die("❌ ไม่พบ concert_id หรือไม่ได้รับค่า!");
}

// ✅ 1. เช็กว่ารูปเดิมถูกดึงจากฐานข้อมูลได้
$sql_old_img = "SELECT img_concert FROM concerts WHERE concert_id = ?";
$stmt_old = $conn->prepare($sql_old_img);
$stmt_old->bind_param("i", $concert_id);
$stmt_old->execute();
$result_old = $stmt_old->get_result();
$row = $result_old->fetch_assoc();

if ($row) {
    $old_img = $row['img_concert']; // เก็บค่าไฟล์รูปเดิม
    echo "✅ รูปเดิมในฐานข้อมูล: " . $old_img . "<br>";
} else {
    die("❌ ไม่พบข้อมูล concert_id นี้ในฐานข้อมูล!");
}

$stmt_old->close();

// ตั้งค่ารูปเริ่มต้นเป็นรูปเก่า
$img_folder = $old_img;

// ✅ 2. เช็กว่าอัปโหลดรูปใหม่ได้
if (isset($_FILES['ticket_imgfile']) && $_FILES['ticket_imgfile']['error'] == UPLOAD_ERR_OK) {
    $img_name = basename($_FILES['ticket_imgfile']['name']);
    $img_tmp = $_FILES['ticket_imgfile']['tmp_name'];
    $upload_dir = "uploads/";

    // ตรวจสอบและสร้างโฟลเดอร์อัปโหลดหากไม่มี
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $new_img_path = $upload_dir . uniqid() . "_" . $img_name; // ตั้งชื่อไฟล์ใหม่ไม่ให้ซ้ำ

    // ลบรูปเก่าออกจากเซิร์ฟเวอร์ก่อนอัปโหลดรูปใหม่
    if ($old_img && file_exists($old_img)) {
        unlink($old_img);
        echo "🗑️ ลบรูปเดิมเรียบร้อยแล้ว! <br>";
    }

    // อัปโหลดไฟล์ใหม่
    if (move_uploaded_file($img_tmp, $new_img_path)) {
        $img_folder = $new_img_path; // ใช้รูปใหม่แทนที่
        echo "✅ อัปโหลดรูปใหม่สำเร็จ: " . $img_folder . "<br>";
    } else {
        die("❌ เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ!");
    }
} else {
    echo "❌ ไม่มีการอัปโหลดรูปใหม่ หรือเกิดข้อผิดพลาด!<br>";
}

// ✅ 3. อัปเดตข้อมูลลงฐานข้อมูล
$sql = "UPDATE concerts SET 
            concert_name = ?, 
            venue = ?, 
            concert_date = ?, 
            Start_time = ?, 
            End_time = ?, 
            description = ?, 
            img_concert = ? 
        WHERE concert_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssi", $concert_name, $venue, $concert_date, $start_time, $end_time, $description, $img_folder, $concert_id);

if ($stmt->execute()) {
    echo "<script>
            alert('อัปเดตข้อมูลเสร็จสิ้น');
            window.location.href = 'admin.php';
          </script>";
    exit();
} else {
    echo "❌ เกิดข้อผิดพลาดในการอัปเดต: " . $stmt->error . "<br>";
}


$stmt->close();
$conn->close();
?>
