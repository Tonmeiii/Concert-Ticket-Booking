<?php
session_start();
include '../db_connection.php';

if (!isset($_SESSION['email'])) {
    header("Location: forgot-password.php"); // หากไม่มีอีเมลใน session ให้กลับไปหน้าขอ OTP
    exit();
}

$email = $_SESSION['email']; // ดึงอีเมลที่เก็บไว้ใน session
$error_message = "";
$success_message = "";

// ตรวจสอบคำขอ POST สำหรับยืนยัน OTP
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['otp'])) {
    $otp = $_POST['otp'];

    // ค้นหา OTP จากฐานข้อมูล
    $sql = "SELECT otp_code, otp_expires FROM account WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if ($user['otp_code'] == $otp && strtotime($user['otp_expires']) > time()) {
            // OTP ถูกต้องและยังไม่หมดอายุ
            $_SESSION['verified_email'] = $email;
            header("Location: reset-password.php");
            exit();
        } else {
            $error_message = "OTP ไม่ถูกต้อง หรือหมดอายุแล้ว กรุณาลองใหม่";
        }
    } else {
        $error_message = "ไม่พบอีเมลนี้ในระบบ กรุณาลองใหม่";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยืนยัน OTP</title>
    <link rel="stylesheet" href="../css/styles-login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

    <div class="otp-container">
        <h2>ยืนยัน OTP</h2>

        <?php
        if (!empty($error_message)) {
            echo '<div class="alert alert-danger">' . $error_message . '</div>';
        }
        ?>

        <!-- แสดงอีเมลที่ขอ OTP -->
        <p><strong>อีเมลที่ใช้ขอ OTP:</strong> <?php echo $email; ?></p>

        <form action="otp-verification.php" method="POST">
            <div class="mb-3">
                <input type="text" class="form-control" name="otp" placeholder="กรุณากรอกรหัส OTP" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">ยืนยัน OTP</button>
        </form>

        <div class="mt-3">
            <p><a href="forgot-password.php">กลับไปขอ OTP ใหม่</a></p>
        </div>
    </div>

</body>
</html>
