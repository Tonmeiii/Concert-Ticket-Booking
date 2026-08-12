<?php
// โหลดไฟล์ autoload ของ PHPMailer
require 'phpmailer/PHPMailer-master/src/PHPMailer.php';
require 'phpmailer/PHPMailer-master/src/Exception.php';
require 'phpmailer/PHPMailer-master/src/SMTP.php';

// ใช้ PHPMailer namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// สร้างตัวอย่างของ PHPMailer
$mail = new PHPMailer(true);

try {
    // กำหนดค่า SMTP
    $mail->isSMTP();                                  // ใช้ SMTP
    $mail->Host = 'smtp.gmail.com';                    // SMTP Server (Gmail)
    $mail->SMTPAuth = true;                            // เปิดการตรวจสอบตัวตน
    $mail->Username = 'your_email@gmail.com';          // ที่อยู่อีเมลของคุณ
    $mail->Password = 'your_password';                 // รหัสผ่านของอีเมลของคุณ หรือใช้ App Password สำหรับ Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // ใช้การเข้ารหัส TLS
    $mail->Port = 587;                                 // ใช้พอร์ต 587 สำหรับ TLS

    // กำหนดข้อมูลผู้ส่งและผู้รับ
    $mail->setFrom('your_email@gmail.com', 'Your Name'); // ที่อยู่อีเมลผู้ส่ง
    $mail->addAddress('recipient_email@example.com');   // ที่อยู่อีเมลของผู้รับ

    // กำหนดหัวข้อและเนื้อหาของอีเมล
    $mail->Subject = 'Test email';                      // หัวข้ออีเมล
    $mail->Body    = 'This is a test email sent from PHPMailer.'; // เนื้อหาของอีเมล

    // ส่งอีเมล
    $mail->send();
    echo 'Message has been sent'; // แสดงข้อความว่าอีเมลถูกส่งสำเร็จ
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"; // แสดงข้อผิดพลาดถ้าอีเมลไม่สามารถส่งได้
}
?>
