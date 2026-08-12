<?php
include '../db_connection.php';
session_start();
if (!isset($_SESSION['id_account']) || !isset($_GET['booking_id'])) {
    header("Location: booking_history.php");
    exit();
}

$booking_id = intval($_GET['booking_id']);

// ✅ ใช้ `booking_detail` แทน `booking`
$sql = "SELECT t.ticket_type, t.price, b.quantity, (b.quantity * t.price) AS total_price 
        FROM booking_detail b
        JOIN tickets t ON b.ticket_id = t.ticket_id 
        WHERE b.booking_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ชำระเงิน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles-history.css">
</head>

<body>
    <div >
        <div class="payment-container">
            <h2 class="text-center">💳 ชำระเงิน</h2>

            <h4 class="mt-4">📌 รายการที่ต้องชำระ</h4>
            <ul class="list-group mb-3">
                <?php 
                $total_price = 0;
                while ($row = $result->fetch_assoc()): 
                    $total_price += $row['total_price'];
                ?>
                <li class="list-group-item">
                    <strong>ประเภทตั๋ว:</strong> <?php echo htmlspecialchars($row['ticket_type']); ?><br>
                    <strong>จำนวน:</strong> <?php echo htmlspecialchars($row['quantity']); ?> ใบ<br>
                    <strong>ราคาต่อใบ:</strong> ฿<?php echo number_format($row['price'], 2); ?><br>
                    <strong>รวม:</strong> ฿<?php echo number_format($row['total_price'], 2); ?><br>
                </li>
                <?php endwhile; ?>
            </ul>

            <p class="text-center fs-5">ยอดที่ต้องชำระทั้งหมด: <strong
                    class="text-light">฿<?php echo number_format($total_price, 2); ?></strong></p>

            <form action="process_payment.php" method="post">
                <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
                <input type="hidden" name="amount" value="<?php echo $total_price; ?>">

                <div class="mb-3">
                    <label for="payment_method" class="form-label">เลือกวิธีการชำระเงิน:</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="credit_card">บัตรเครดิต</option>
                        <option value="bank_transfer">โอนผ่านธนาคาร</option>
                        <option value="paypal">PayPal</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">✅ ยืนยันการชำระเงิน</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelector("form").addEventListener("submit", function(event) {
        event.preventDefault(); // ป้องกันการโหลดหน้าใหม่

        let formData = new FormData(this);

        fetch("process_payment.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message); // แจ้งเตือนว่าชำระเงินสำเร็จ
                    window.location.href = data.redirect_url; // เปลี่ยนหน้าไป success.php
                } else {
                    alert("❌ " + data.message); // แจ้งเตือนข้อผิดพลาด
                }
            })
            .catch(error => console.error("Error:", error));
    });
    </script>

</body>

</html>