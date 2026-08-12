<?php
session_start();
include '../db_connection.php';

// ตรวจสอบว่ามีอีเมลที่ยืนยันแล้วหรือไม่
if (!isset($_SESSION['verified_email'])) {
    $_SESSION['error'] = "ไม่พบอีเมลที่ยืนยันแล้ว";
    header("Location: forgot-password.php");
    exit();
}

$email = $_SESSION['verified_email'];
$error_message = "";
$success_message = "";

// ตรวจสอบคำขอ POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // ตรวจสอบความถูกต้องของรหัสผ่าน
    if (empty($new_password) || empty($confirm_password)) {
        $error_message = "กรุณากรอกรหัสผ่านให้ครบถ้วน";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "รหัสผ่านไม่ตรงกัน กรุณาลองใหม่";
    } elseif (strlen($new_password) < 6) {
        $error_message = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    } else {
        // แฮชรหัสผ่านใหม่ก่อนบันทึก
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // อัปเดตรหัสผ่านในฐานข้อมูล
        $sql = "UPDATE account SET password_account = ?, otp_code = NULL, otp_expires = NULL WHERE email = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            $error_message = "เกิดข้อผิดพลาด SQL: " . $conn->error;
        } else {
            $stmt->bind_param("ss", $hashed_password, $email);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $success_message = "รีเซ็ตรหัสผ่านสำเร็จ! กำลังนำคุณไปที่หน้าล็อกอิน...";
                unset($_SESSION['verified_email']); // ลบ session ของอีเมลที่ยืนยันแล้ว
                header("refresh:2; url=login.php"); // รอ 2 วิ แล้วไปที่ login.php
            } else {
                $error_message = "ไม่พบอีเมลในระบบ หรือรหัสผ่านไม่ได้เปลี่ยนแปลง";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รีเซ็ตรหัสผ่าน</title>
    <link rel="stylesheet" href="../css/styles-login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

    <div class="reset-password-container">
        <h2>รีเซ็ตรหัสผ่าน</h2>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?= $error_message ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?= $success_message ?></div>
        <?php endif; ?>

        <form action="reset-password.php" method="POST">
            <div class="mb-3">
                <input type="password" class="form-control" name="new_password" placeholder="รหัสผ่านใหม่" required>
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="confirm_password" placeholder="ยืนยันรหัสผ่าน" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">ตั้งรหัสผ่านใหม่</button>
        </form>

        <div class="mt-3">
            <p><a href="login.php">กลับไปที่หน้าเข้าสู่ระบบ</a></p>
        </div>
    </div>

</body>
</html>
