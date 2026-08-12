<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connection.php';

// รับค่าจาก URL
if (isset($_GET['id'])) {
    $concert_id = intval($_GET['id']);

    // ดึงข้อมูลคอนเสิร์ตจากฐานข้อมูล
    $sql = "SELECT * FROM concerts WHERE concert_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $concert_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // ตรวจสอบว่าพบข้อมูลหรือไม่
    if ($result->num_rows > 0) {
        $concert = $result->fetch_assoc();
    } else {
        die("ไม่พบข้อมูลคอนเสิร์ต");
    }
} else {
    die("Invalid request");
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $concert['concert_name']; ?> | The Concert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/concert_detail.css">
</head>

<body>
<header class="p-3 mb-3">
    <div class="container d-flex align-items-center justify-content-center position-relative">
        <a href="index.php" class="back-button position-absolute start-0"></a>
        <a href="index.php"><h1 class="text-center mb-0">The Concert</h1></a>
    </div>
</header>

    <main class="container">
        <div class="row g-4">
            <!-- Column for Image -->
            <div class="col-md-6">
                <img src="<?php echo $concert['img_concert']; ?>" alt="<?php echo $concert['concert_name']; ?>"
                    class="img-fluid rounded">
            </div>
            <!-- Column for Details -->
            <div class="col-md-6 d-flex flex-column">
                <h2><?php echo $concert['concert_name']; ?></h2>
                <p><strong>วันที่:</strong> <?php echo date("j M Y", strtotime($concert['concert_date'])); ?></p>
                <p><strong>เวลา:</strong> <?php echo date("H:i", strtotime($concert['Start_time'])); ?> -
                    <?php echo date("H:i", strtotime($concert['End_time'])); ?> น.</p>
                <p><strong>สถานที่:</strong> <?php echo $concert['venue']; ?></p>
                <!-- <p><strong>ราคา:</strong> ฿<?php echo number_format($concert['price'], 2); ?></p> -->
                <div class="mt-auto">
                    <a href="Booking/buy_ticket.php?id=<?php echo $concert['concert_id']; ?>"
                        class="btn btn-primary w-100">ซื้อบัตร</a>

                </div>
            </div>
            <!-- Description Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <h3>รายละเอียดคอนเสิร์ต</h3>
                    <p><?php echo nl2br($concert['description']); ?></p>
                </div>
            </div>
    </main>
</body>

</html>