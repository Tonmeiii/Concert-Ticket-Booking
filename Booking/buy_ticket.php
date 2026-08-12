<?php
include '../db_connection.php';

session_start();
if (!isset($_SESSION['id_account'])) {
    header("Location: ../log/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $concert_id = intval($_GET['id']);
    $sql = "SELECT * FROM concerts WHERE concert_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $concert_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $concert = $result->fetch_assoc();
    } else {
        die("ไม่พบข้อมูลคอนเสิร์ต");
    }
} else {
    die("Invalid request");
}

$sql = "SELECT * FROM tickets WHERE concert_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $concert_id);
$stmt->execute();
$tickets = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จองบัตรคอนเสิร์ต | <?php echo htmlspecialchars($concert['concert_name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/buytickett.css">
</head>
    
<body>
    <div class="container mt-5" style="position: relative;">
        <button class="btn-close" id="closeButton" data-concert-id="<?php echo $concert_id; ?>"aria-label="Close">&times;</button> <!-- ปุ่มกากบาท -->
        <h2 class="text-center">จองบัตรคอนเสิร์ต: <?php echo htmlspecialchars($concert['concert_name']); ?></h2><br><br>
        <div class="row">
        <div class="col-md-8">
            <?php if ($tickets->num_rows > 0) { ?>
        <?php while ($ticket = $tickets->fetch_assoc()) { ?>
            <div class="ticket-card" data-price="<?php echo $ticket['price']; ?>" 
                data-max="<?php echo min(10, $ticket['available_quantity']); ?>"
                data-remaining="<?php echo $ticket['available_quantity']; ?>">

                <h4><?php echo htmlspecialchars($ticket['ticket_type']); ?></h4>
                <p>฿<?php echo $ticket['price']; ?></p>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="_icon-d icon-cal me-2"></span>
                        <span class="text-success mb-0"><?php echo date('d M Y', strtotime($concert['concert_date'])); ?></span>
                    </div>
                    
                    <div class="d-flex align-items-center">
                    <?php if ($ticket['available_quantity'] <=5 && $ticket['available_quantity'] > 0) { ?>
                        <p class="text-warning mb-0 me-3 fw-bold">บัตรเหลือน้อย!</p>
                    <?php } ?>
                    
                        <?php if ($ticket['available_quantity'] > 0) { ?>
                            <button class="btn btn-light btn-circle decrease">-</button>
                            <input type="text" value="0" class="form-control text-center mx-2 ticketCount" style="width: 50px;" disabled>
                            <button class="btn btn-light btn-circle increase">+</button>
                        <?php } else { ?>
                            <h4 class="text-danger">บัตรหมด</h4>
                        <?php } ?>
                        
                    </div>
                </div>

                
            </div>
        <?php } ?>
    <?php } else { ?>
        <h2 class="ticket-no">ไม่มีสินค้า</h2>
    <?php } ?>

</div>

<div class="col-md-4">
    <div class="summary p-3 rounded shadow bg-white">
        <h5 class="text-center fw-bold">สรุปรายการสั่งซื้อ</h5>
        <hr>
        <div id="ticketList" class="mb-3">
            <!-- รายการตั๋วแต่ละประเภทจะแสดงที่นี่ -->
        </div>
        <p class="fw-bold">จำนวน: <span id="totalTickets">0</span> ใบ</p>
        <p class="fs-5 fw-bold">฿ <span id="totalPrice">0.00</span></p>
        <button id="bookButton" class="btn btn-danger w-100 py-2 fw-bold" data-concert-id="<?php echo $concert_id; ?>" disabled>ชำระเงิน</button>
    </div>
</div>

        </div>
    </div>
    
    <script src="../js/buyy.js"></script>
</body>

</html>