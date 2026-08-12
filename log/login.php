<?php
session_start();
include '../db_connection.php'; // เชื่อมต่อฐานข้อมูล
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="../css/styles-login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
    </style>
</head>
<body>

    <div class="login-container">
        <h2>เข้าสู่ระบบ</h2>
        
        <?php
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="process-login.php" method="POST">
            <div class="mb-3">
                <input type="text" class="form-control" name="username_account" placeholder="ชื่อผู้ใช้ หรือ อีเมล" required>
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password_account" placeholder="รหัสผ่าน" required>
            </div>
            <button type="submit" class="btn btn-primary">เข้าสู่ระบบ</button>
        </form>

        <div class="mt-3">
            <a href="forgot-password.php">ลืมรหัสผ่าน</a> | 
            <a href="form-register.php">สมัครสมาชิก</a>
        </div>
    </div>

</body>
</html>
