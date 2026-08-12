<?php
session_start();
include '../db_connection.php'; // เชื่อมต่อฐานข้อมูล
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    <link rel="stylesheet" href="../css/styles-login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

    <div class="register-container">
        <h2>สมัครสมาชิก</h2>
        
        <?php
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="process-register.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <input type="text" class="form-control" name="username" placeholder="ชื่อผู้ใช้" required>
            </div>
            <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="อีเมล" required>
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="รหัสผ่าน" required>
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="confirm_password" placeholder="ยืนยันรหัสผ่าน" required>
            </div>
            
            <button type="submit" class="btn btn-primary">สมัครสมาชิก</button>
        </form>

        <div class="mt-3">
            <a href="login.php">มีบัญชีอยู่แล้ว? เข้าสู่ระบบ</a>
        </div>
    </div>

</body>
</html>
