<?php
session_start();
include '../db_connection.php';
// ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
if (!isset($_SESSION['id_account'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id_account'];
$sql = "SELECT * FROM account WHERE id_account = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    echo "ไม่พบข้อมูลผู้ใช้";
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ผู้ใช้</title>
    <link rel="stylesheet" href="../css/profile.css">
</head>
<body>
    <div class="profile-container">
        <div class="profile-card">
            <h1>โปรไฟล์ของ <?php echo htmlspecialchars($user['username']); ?></h1>
            <div class="profile-info">
                <p><strong>ชื่อ:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>อีเมล:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <!-- <p><strong>วันที่สมัคร:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p> -->
            </div>
            <div class="profile-actions">
                <a href="../Booking/booking_history.php" class="btn">ประวัติการจอง</a>
                <a href="logout.php" class="btn logout-btn">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</body>
</html>
