<?php
session_start();
include '../db_connection.php'; // เชื่อมต่อฐานข้อมูล

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ตรวจสอบว่ารหัสผ่านตรงกันหรือไม่
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
        header("Location: form-register.php");
        exit();
    }

    // ตรวจสอบว่าชื่อผู้ใช้หรืออีเมลซ้ำหรือไม่
    $sql_check = "SELECT * FROM account WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql_check);
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้ไปแล้ว";
        header("Location: form-register.php");
        exit();
    }

    // เข้ารหัสรหัสผ่านก่อนบันทึก
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // บันทึกข้อมูลลงฐานข้อมูล
    $sql = "INSERT INTO account (username, email, password_account) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    if ($stmt->execute()) {
        $_SESSION['message'] = "สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาดในการสมัครสมาชิก";
        header("Location: form-register.php");
        exit();
    }
}
?>
