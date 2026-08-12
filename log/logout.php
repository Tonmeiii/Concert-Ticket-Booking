<?php
session_start();

// ล้างข้อมูลทั้งหมดใน session
session_unset();

// ทำลาย session
session_destroy();

// รีไดเรกไปที่หน้าเข้าสู่ระบบ
header('Location: ../index.php');
exit();
?>
