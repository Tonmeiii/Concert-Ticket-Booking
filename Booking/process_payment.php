<?php
include '../db_connection.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_account'])) {
    echo json_encode(["success" => false, "message" => "กรุณาเข้าสู่ระบบ"]);
    exit();
}

// ✅ ตรวจสอบค่าที่ส่งมา
if (!isset($_POST['booking_id']) || !isset($_POST['payment_method']) || !isset($_POST['amount'])) {
    echo json_encode(["success" => false, "message" => "ข้อมูลไม่ถูกต้อง"]);
    exit();
}

$booking_id = intval($_POST['booking_id']);
$payment_method = $_POST['payment_method'];
$amount = floatval($_POST['amount']);
$payment_date = date("Y-m-d H:i:s");

// ✅ Debugging เช็คค่าที่รับมา
error_log("📌 Booking ID: " . $booking_id);
error_log("📌 Payment Method: " . $payment_method);
error_log("📌 Amount: " . $amount);

// ✅ ตรวจสอบ `booking_id`
$sql_check_booking = "SELECT total_price, status FROM booking WHERE booking_id = ?";
$stmt_check = $conn->prepare($sql_check_booking);
$stmt_check->bind_param("i", $booking_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "ไม่พบคำสั่งจอง"]);
    exit();
}

$booking = $result_check->fetch_assoc();

// ✅ ตรวจสอบว่าชำระเงินไปแล้วหรือไม่
if ($booking['status'] === 'paid') {
    echo json_encode(["success" => false, "message" => "คำสั่งจองนี้ชำระเงินแล้ว"]);
    exit();
}

// ✅ ตรวจสอบยอดเงินที่ชำระ
if ($amount < $booking['total_price']) {
    echo json_encode(["success" => false, "message" => "ยอดเงินไม่ตรงกับราคาที่ต้องชำระ"]);
    exit();
}

try {
    mysqli_begin_transaction($conn);

    // ✅ 1. เพิ่มข้อมูลลง `payment`
    $sql_payment = "INSERT INTO payment (booking_id, payment_status, payment_date, payment_method, amount) 
                    VALUES (?, 'success', ?, ?, ?)";
    $stmt_payment = $conn->prepare($sql_payment);
    $stmt_payment->bind_param("issd", $booking_id, $payment_date, $payment_method, $amount);
    $stmt_payment->execute();

    // ✅ 2. อัปเดต `booking.status` เป็น `paid`
    $sql_update_booking = "UPDATE booking SET status = 'paid' WHERE booking_id = ?";
    $stmt_update = $conn->prepare($sql_update_booking);
    $stmt_update->bind_param("i", $booking_id);
    $stmt_update->execute();

    mysqli_commit($conn);

    // ✅ 3. ส่ง response พร้อม redirect_url
    echo json_encode([
        "success" => true,
        "message" => "ชำระเงินสำเร็จ!",
        "redirect_url" => "success.php?booking_id=" . $booking_id
    ]);

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(["success" => false, "message" => "เกิดข้อผิดพลาดในการชำระเงิน: " . $e->getMessage()]);
}

?>
