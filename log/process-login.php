<?php
session_start();
include '../db_connection.php'; // เชื่อมต่อฐานข้อมูล

// รับค่าจากฟอร์ม
$username = $_POST['username_account'];
$password = $_POST['password_account'];

// ค้นหาข้อมูลจากฐานข้อมูล
$sql = "SELECT * FROM account WHERE username = ? OR email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $username, $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // ตรวจสอบรหัสผ่าน
    // สมมุติว่าใช้การเข้ารหัสรหัสผ่านด้วย salt (bcrypt, SHA, etc.)
    $hashedPassword = $user['password_account'];
    if (password_verify($password, $hashedPassword)) {
        // ถ้ารหัสผ่านถูกต้อง ให้บันทึกข้อมูลผู้ใช้ลงใน session
        $_SESSION['id_account'] = $user['id_account'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_account'] = $user['role_account'];
        
        // การนำผู้ใช้ไปที่หน้าหลัก
        header('Location: ../index.php');
        exit();
    } else {
        // ถ้ารหัสผ่านไม่ถูกต้อง
        $_SESSION['error'] = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
        header('Location: login.php');
        exit();
    }
} else {
    // ถ้าหาผู้ใช้ไม่พบ
    $_SESSION['error'] = "ชื่อผู้ใช้หรืออีเมลไม่ถูกต้อง";
    header('Location: login.php');
    exit();
}
?>
