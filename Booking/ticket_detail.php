<?php
include '../db_connection.php';
session_start();
if (!isset($_SESSION['id_account'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['booking_id'])) {
    header("Location: history.php");
    exit();
}

$booking_id = $_GET['booking_id'];
$id_account = $_SESSION['id_account'];

// ✅ ดึงข้อมูลการจองทั้งหมดของลูกค้าเพื่อกำหนดลำดับ
$sql_all_bookings = "SELECT booking_id FROM booking WHERE id_account = ? ORDER BY created_at ASC";
$stmt = $conn->prepare($sql_all_bookings);
$stmt->bind_param("i", $id_account);
$stmt->execute();
$result_all_bookings = $stmt->get_result();

$bookings = [];
$counter = 1;
$booking_position = null;

while ($row = $result_all_bookings->fetch_assoc()) {
    $bookings[$row['booking_id']] = $counter;
    if ($row['booking_id'] == $booking_id) {
        $booking_position = $counter;
    }
    $counter++;
}

// ✅ ดึงข้อมูลคำสั่งจองที่ต้องการดูรายละเอียด
$sql_booking = "SELECT b.booking_id, c.concert_name, b.total_price, b.status, b.created_at
                FROM booking b
                JOIN concerts c ON b.concert_id = c.concert_id
                WHERE b.booking_id = ?";
$stmt = $conn->prepare($sql_booking);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result_booking = $stmt->get_result();
$booking = $result_booking->fetch_assoc();

if (!$booking) {
    header("Location: history.php");
    exit();
}

// ✅ ดึงข้อมูลบัตรที่ซื้อ
$sql_tickets = "SELECT t.ticket_type, t.price, bd.quantity
                FROM booking_detail bd
                JOIN tickets t ON bd.ticket_id = t.ticket_id
                WHERE bd.booking_id = ?";
$stmt = $conn->prepare($sql_tickets);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result_tickets = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔍 รายละเอียดการจอง</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles-history.css">
</head>
<body>
    <div class="details-container">
        <h2 class="text-center">🔍 รายละเอียดการจอง</h2>
        <p><strong>📌 คำสั่งจอง:</strong> #<?php echo $booking_position; ?></p>
        <p><strong>🎵 คอนเสิร์ต:</strong> <?php echo htmlspecialchars($booking['concert_name']); ?></p>
        <p><strong>📅 วันที่จอง:</strong> <?php echo date("d/m/Y H:i", strtotime($booking['created_at'])); ?></p>
        <p><strong>⏳ สถานะ:</strong> <?php 
            if ($booking['status'] === 'paid') {
                echo "<span style='color:#4CAF50;'>✅ ชำระแล้ว</span>";
            } elseif ($booking['status'] === 'pending') {
                echo "<span style='color:#FFC107;'>⏳ รอชำระเงิน</span>";
            } else {
                echo "<span style='color:#F44336;'>❌ ยกเลิกแล้ว</span>";
            }
        ?></p>

        <h3 class="mt-4">🎟️ บัตรที่ซื้อ</h3>
        <table class="details-table">
            <thead>
                <tr>
                    <th>ประเภทบัตร</th>
                    <th>ราคา/ใบ</th>
                    <th>จำนวน</th>
                    <th>รวม</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($ticket = $result_tickets->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($ticket['ticket_type']); ?></td>
                    <td>฿<?php echo number_format($ticket['price'], 2); ?></td>
                    <td><?php echo $ticket['quantity']; ?></td>
                    <td>฿<?php echo number_format($ticket['price'] * $ticket['quantity'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <h4 class="mt-4 text-end">💰 ยอดรวม: ฿<?php echo number_format($booking['total_price'], 2); ?></h4>
        
        <a href="booking_history.php" class="btn-back">📜 กลับไปยังประวัติการจอง</a>
    </div>
</body>
</html>
