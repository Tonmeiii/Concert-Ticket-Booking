<?php
include '../db_connection.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_account'])) {
    echo json_encode(["success" => false, "message" => "กรุณาเข้าสู่ระบบ"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['concert_id']) || !isset($data['tickets']) || !is_array($data['tickets'])) {
    echo json_encode(["success" => false, "message" => "ข้อมูลไม่ถูกต้อง"]);
    exit();
}

$id_account = $_SESSION['id_account'];
$concert_id = intval($data['concert_id']);
$tickets = $data['tickets'];
$booking_date = date("Y-m-d H:i:s");

if (empty($tickets)) {
    echo json_encode(["success" => false, "message" => "ไม่มีรายการบัตรที่จอง"]);
    exit();
}

try {
    mysqli_begin_transaction($conn);

    // **1️⃣ สร้าง `booking_id` ใหม่เสมอ**
    $sql_booking = "INSERT INTO booking (id_account, concert_id, total_price, status, created_at) 
                    VALUES (?, ?, ?, 'pending', ?)";
    $stmt_booking = $conn->prepare($sql_booking);

    $total_price = 0;
    $ticket_data = [];

    // **2️⃣ ใช้ `ticket_type` ค้นหา `ticket_id` และ `available_quantity`**
    $sql_ticket = "SELECT ticket_id, price, available_quantity FROM tickets WHERE concert_id = ? AND ticket_type = ?";
    $stmt_ticket = $conn->prepare($sql_ticket);

    foreach ($tickets as $ticket) {
        if (!isset($ticket['ticketType']) || !isset($ticket['count']) || !is_numeric($ticket['count'])) {
            echo json_encode(["success" => false, "message" => "ข้อมูลตั๋วไม่ถูกต้อง: " . json_encode($ticket)]);
            exit();
        }

        $ticket_type = $ticket['ticketType'];
        $ticket_count = intval($ticket['count']);

        $stmt_ticket->bind_param("is", $concert_id, $ticket_type);
        $stmt_ticket->execute();
        $result = $stmt_ticket->get_result();

        if ($result->num_rows === 0) { 
            echo json_encode(["success" => false, "message" => "ไม่พบข้อมูลตั๋วสำหรับ Ticket Type: " . $ticket_type]);
            exit();
        }

        $ticket_row = $result->fetch_assoc();

        // **3️⃣ ตรวจสอบว่ายังมีตั๋วเหลือหรือไม่**
        if ($ticket_row['available_quantity'] < $ticket_count) {
            echo json_encode(["success" => false, "message" => "ตั๋ว " . $ticket_type . " เหลือไม่พอ!"]);
            exit();
        }

        // **4️⃣ คำนวณราคารวมของแต่ละตั๋ว**
        $total_ticket_price = $ticket_row['price'] * $ticket_count;
        $total_price += $total_ticket_price;

        $ticket_data[] = [
            "ticket_id" => $ticket_row['ticket_id'],
            "total_price" => $total_ticket_price,
            "quantity" => $ticket_count
        ];
    }

    $stmt_booking->bind_param("iids", $id_account, $concert_id, $total_price, $booking_date);
    $stmt_booking->execute();
    $booking_id = $stmt_booking->insert_id;

    // **5️⃣ เพิ่มข้อมูลลงใน `booking_detail`**
    $sql_detail = "INSERT INTO booking_detail (booking_id, ticket_id, quantity, price) 
                   VALUES (?, ?, ?, ?)";
    $stmt_detail = $conn->prepare($sql_detail);

    foreach ($ticket_data as $ticket) {
        $stmt_detail->bind_param("iiid", $booking_id, $ticket['ticket_id'], $ticket['quantity'], $ticket['total_price']);
        $stmt_detail->execute();
    }

    // **6️⃣ อัปเดต `available_quantity` ลดจำนวนที่นั่งที่เหลือ**
    $sql_update = "UPDATE tickets SET available_quantity = available_quantity - ? WHERE ticket_id = ?";
    $stmt_update = $conn->prepare($sql_update);
    foreach ($ticket_data as $ticket) {
        $stmt_update->bind_param("ii", $ticket['quantity'], $ticket['ticket_id']);
        $stmt_update->execute();
    }

    mysqli_commit($conn);

    $response = [
        "success" => true,
        "message" => "จองบัตรสำเร็จ!",
        "redirect_url" => "http://localhost/concert/Booking/payment.php?booking_id=" . $booking_id
    ];
    echo json_encode($response);

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(["success" => false, "message" => "เกิดข้อผิดพลาด: " . $e->getMessage()]);
}

?>
