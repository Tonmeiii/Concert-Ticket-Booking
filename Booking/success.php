<?php
session_start();
if (!isset($_SESSION['id_account']) || !isset($_GET['booking_id'])) {
    header("Location: booking_history.php");
    exit();
}

$booking_id = intval($_GET['booking_id']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎉 ชำระเงินสำเร็จ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles-history.css">
</head>
<body>
    <div class="box-success">
    <div class="container">
        <h2>✅ ชำระเงินสำเร็จ!</h2>
        <p>คำสั่งจองของคุณ (#<?php echo $booking_id; ?>) ได้รับการชำระเงินเรียบร้อยแล้ว</p>
        <a href="booking_history.php" class="btn btn-primary">📜 ดูประวัติการจอง</a>
        <a href="../index.php" class="btn btn-secondary">🏠 กลับสู่หน้าหลัก</a>
    </div>
    </div>
    
</body>
</html>
