<?php
include 'db_connection.php';

$query = isset($_POST['query']) ? "%" . $_POST['query'] . "%" : "%";

// ค้นหาในฐานข้อมูล (เฉพาะคอนเสิร์ตที่ไม่ถูกลบ) พร้อม join ตาราง tickets
// รวมจำนวน available_quantity ของแต่ละประเภทเข้าด้วยกัน
$sql = "SELECT c.concert_id, c.concert_name, c.venue, c.concert_date, c.img_concert, 
               COALESCE(SUM(t.available_quantity), 0) AS total_available_quantity
        FROM concerts c
        LEFT JOIN tickets t ON c.concert_id = t.concert_id
        WHERE (c.concert_name LIKE ? OR c.venue LIKE ?)
          AND c.del_concert = 0
        GROUP BY c.concert_id, c.concert_name, c.venue, c.concert_date, c.img_concert
        ORDER BY c.concert_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $query, $query);  // ใช้ 2 param สำหรับค้นหาทั้ง concert_name และ venue
$stmt->execute();
$result = $stmt->get_result();

$output = "";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // เช็ควันที่ ถ้า concert_date น้อยกว่าวันนี้ถือว่าหมดเขต
        $isExpired = (strtotime($row['concert_date']) < strtotime(date("Y-m-d")));
        
        // ถ้าหมดเขตให้ข้ามการแสดงผลของคอนเสิร์ตนี้ไป
        if ($isExpired) {
            continue;  // ข้ามการแสดงคอนเสิร์ตที่หมดเขต
        }

        $output .= '<div class="col-lg-4">';
        // ถ้ายังไม่หมดเขตและมีบัตรคงเหลือ ให้ wrap ด้วย <a> เพื่อให้คลิกได้
        if ($row['total_available_quantity'] > 0) {
            $output .= '<a href="concert_detail.php?id=' . $row['concert_id'] . '" class="text-decoration-none">';
        } else {
            // ถ้าบัตรหมด ให้ใช้ div ปกติ
            $output .= '<div class="sold-out-block">';
        }
        
        $output .= '  <div class="item">';
        $output .= '      <div class="row">';
        $output .= '          <div class="col-5">';
        $output .= '              <img alt="' . htmlspecialchars($row['concert_name']) . '" src="' . $row['img_concert'] . '" class="img-thumb" width="150px">';
        $output .= '          </div>';
        $output .= '          <div class="col-7">';
        $output .= '              <div class="recom-detail-box">';
        $output .= '                  <div class="concert-title">' . htmlspecialchars($row['concert_name']) . '</div>';
        $output .= '                  <div class="concert-date"><i class="_icon-d icon-cal"></i> ' . date("j M Y", strtotime($row['concert_date'])) . '</div>';
        $output .= '                  <div class="concert-local"><i class="_icon-d icon-location"></i> ' . htmlspecialchars($row['venue']) . '</div>';
        $output .= '                  <div class="concert-quantity text-white"><i class="_icon-d icon-ticket"></i> จำนวนบัตรคงเหลือ: ' . htmlspecialchars($row['total_available_quantity']) . '</div>';
        $output .= '                  <div class="post-button">';
        // กำหนดข้อความในปุ่มตามเงื่อนไข
        if ($row['total_available_quantity'] > 0) {
            $output .= '                      <div class="concert-btn"><span>ซื้อบัตร</span></div>';
        } else {
            $output .= '                      <div class="concert-btn sold-out-btn text-black"><span>Sold Out</span></div>';
        }
        $output .= '                  </div>';
        $output .= '              </div>';
        $output .= '          </div>';
        $output .= '      </div>';
        $output .= '  </div>';
        
        // ปิดแท็ก <a> หรือ <div> ตามที่เราเปิดไว้
        if ($row['total_available_quantity'] > 0) {
            $output .= '</a>';
        } else {
            $output .= '</div>';
        }
        $output .= '</div>';
    }
} else {
    $output = '<p class="text-white text-center">❌ ไม่พบข้อมูลคอนเสิร์ต</p>';
}

echo $output;
?>

<head>
    <style>
        .sold-out-btn {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
