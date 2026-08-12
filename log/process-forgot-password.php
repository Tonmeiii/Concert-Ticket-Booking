<?php
session_start();
include '../db_connection.php'; // เชื่อมต่อฐานข้อมูล
include __DIR__ . '../vendor/autoload.php'; // โหลด PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    if (!empty($email)) {
        // ค้นหาผู้ใช้จากอีเมล
        $query = "SELECT * FROM account WHERE email = ?"; // ใช้ตาราง account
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
                    $_SESSION['message'] = "OTP has been sent to your email.";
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

// เปลี่ยนเส้นทางกลับไปที่หน้า forgot-password.php
header("Location: forgot-password.php");
exit();
?>
