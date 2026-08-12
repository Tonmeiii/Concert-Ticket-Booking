<?php
session_start();
require '../db_connection.php'; // เชื่อมต่อฐานข้อมูล
require '../vendor/autoload.php'; // โหลด PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];

    if (!empty($email)) {
        // ค้นหาผู้ใช้จากอีเมล
        $query = "SELECT * FROM account WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // สร้าง OTP แบบสุ่ม 6 หลัก
            $otp = random_int(100000, 999999);
            $expires_at = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            // บันทึก OTP ลงฐานข้อมูล
            $updateQuery = "UPDATE account SET otp_code = ?, otp_expires = ? WHERE email = ?";
            $stmt = $conn->prepare($updateQuery);
            $stmt->bind_param('sss', $otp, $expires_at, $email);
            $stmt->execute();

            // ตั้งค่า PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'ice14275za@gmail.com'; // เปลี่ยนเป็นอีเมลของคุณ
                $mail->Password = 'xgen nwio pful ttsj'; // ใช้ App Password ที่สร้าง
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                // ตั้งค่าอีเมล
                $mail->setFrom('your-email@gmail.com', 'Concert Tickets');
                $mail->addAddress($email);
                $mail->Subject = "Your OTP Code";
                $mail->Body = "Your OTP code is: $otp\n\nThis code will expire in 10 minutes.";

                // ส่งอีเมล
                if ($mail->send()) {
                    $_SESSION['email'] = $email; // เก็บอีเมลใน session เพื่อใช้ต่อ
                    $_SESSION['message'] = "OTP has been sent to your email.";
                    header("Location: otp-verification.php"); // เปลี่ยนเส้นทางไปหน้า otp-verification.php
                    exit();
                } else {
                    $_SESSION['error'] = "Failed to send OTP. Please try again.";
                }
            } catch (Exception $e) {
                $_SESSION['error'] = "Mailer Error: " . $mail->ErrorInfo;
            }
        } else {
            $_SESSION['error'] = "No user found with that email address.";
        }
    } else {
        $_SESSION['error'] = "Please enter your email address.";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลืมรหัสผ่าน</title>
    <link rel="stylesheet" href="../css/styles-login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

    <div class="forgot-password-container">
        <h2>ลืมรหัสผ่าน</h2>

        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-success">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }

        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="forgot-password.php" method="POST">
            <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="กรุณากรอกอีเมลของคุณ" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">ส่งรหัส OTP</button>
        </form>

        <div class="mt-3">
            <a href="login.php">กลับสู่หน้าล็อกอิน</a>
        </div>
    </div>

</body>
</html>
