<?php
include '../db_connection.php';
session_start();
if (!isset($_SESSION['id_account'])) {
    header("Location: login.php");
    exit();
}

$id_account = $_SESSION['id_account'];

// ✅ ดึงข้อมูลการจองทั้งหมดของลูกค้า
$sql = "SELECT b.booking_id, c.concert_name, b.total_price, b.status, b.created_at 
        FROM booking b
        JOIN concerts c ON b.concert_id = c.concert_id
        WHERE b.id_account = ?
        ORDER BY b.created_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_account);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📜 ประวัติการจองของฉัน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles-history.css">
</head>
<body>
    <div class="history-container">
        <h2 class="text-center">📜 ประวัติการจองของฉัน</h2>
        
        <?php if ($result->num_rows > 0): ?>
        <table class="history-table">
            <thead>
                <tr>
                    <th>📌 คำสั่งจอง</th>
                    <th>🎵 คอนเสิร์ต</th>
                    <th>💰 ยอดชำระ</th>
                    <th>⏳ สถานะ</th>
                    <th>📅 วันที่จอง</th>
                    <th>🔎 รายละเอียด</th>
                </tr>
            </thead>
            <tbody>
    <?php $counter = 1; // เริ่มนับลำดับ ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $counter; ?></td> <!-- ใช้ลำดับที่แทน booking_id -->
        <td><?php echo htmlspecialchars($row['concert_name']); ?></td>
        <td>฿<?php echo number_format($row['total_price'], 2); ?></td>
        <td>
            <?php if ($row['status'] === 'paid'): ?>
                <span class="status-paid">✅ ชำระแล้ว</span>
            <?php elseif ($row['status'] === 'pending'): ?>
                <span class="status-pending">⏳ รอชำระเงิน</span>
            <?php else: ?>
                <span class="status-cancelled">❌ ยกเลิกแล้ว</span>
            <?php endif; ?>
        </td>
        <td><?php echo date("d/m/Y H:i", strtotime($row['created_at'])); ?></td>
        <td class="history-action">
            <?php if ($row['status'] === 'pending'): ?>
                <a href="payment.php?booking_id=<?php echo $row['booking_id']; ?>" class="btn btn-pay btn-sm">
                    💳 ชำระเงิน
                </a>
            <?php else: ?>
                <a href="ticket_detail.php?booking_id=<?php echo $row['booking_id']; ?>" class="btn btn-details btn-sm">
                    🔍 ดูรายละเอียด
                </a>
            <?php endif; ?>
        </td>
    </tr>
    <?php $counter++; // เพิ่มลำดับ ?>
    <?php endwhile; ?>
</tbody>

        </table>
        <?php else: ?>
        <p class="text-center mt-4">❌ ยังไม่มีรายการจอง</p>
        <?php endif; ?>
        
        <a href="../index.php" class="btn-back">🏠 กลับสู่หน้าหลัก</a>
    </div>
</body>
</html>
