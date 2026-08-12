<?php
include 'db_connection.php';

$searchQuery = "";
$isSearchMode = false; // กำหนดค่าเริ่มต้น

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $searchQuery = " AND (concert_name LIKE '%$search%' OR concert_date LIKE '%$search%' OR venue LIKE '%$search%')";
    $isSearchMode = true; // อยู่ในโหมดค้นหา
}

// ตรวจสอบค่าหน้าปัจจุบัน (Pagination)
$items_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $items_per_page;

// ถ้าอยู่ในโหมดค้นหาให้ดึงทุกข้อมูลที่ตรงเงื่อนไข โดยไม่ใช้ LIMIT
if ($isSearchMode) {
    $sql = "SELECT concerts.*, 
                GROUP_CONCAT(CONCAT(tickets.ticket_type, ' ', tickets.price, ' ', tickets.available_quantity) SEPARATOR '<br>') AS ticket_info
            FROM concerts
            LEFT JOIN tickets ON concerts.concert_id = tickets.concert_id 
            WHERE concerts.del_concert != 1" . $searchQuery . 
            " GROUP BY concerts.concert_id";
} else {
    $sql = "SELECT concerts.*, 
                GROUP_CONCAT(CONCAT(tickets.ticket_type, ' ', tickets.price, ' ', tickets.available_quantity) SEPARATOR '<br>') AS ticket_info
            FROM concerts
            LEFT JOIN tickets ON concerts.concert_id = tickets.concert_id 
            WHERE concerts.del_concert != 1" . $searchQuery . 
            " GROUP BY concerts.concert_id LIMIT $items_per_page OFFSET $offset";
}

$result = $conn->query($sql);

// ดึงจำนวนคอนเสิร์ตทั้งหมด (เฉพาะในโหมดปกติ)
if (!$isSearchMode) {
    $total_sql = "SELECT COUNT(*) AS total FROM concerts WHERE del_concert != 1";
    $total_result = $conn->query($total_sql);
    $total_row = $total_result->fetch_assoc();
    $total_items = $total_row['total'];
    $total_pages = ceil($total_items / $items_per_page);
}

// เริ่มต้นตัวแปรลำดับ
$i = $offset + 1;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $ticket_info = $row['ticket_info'] ? $row['ticket_info'] : 'No tickets available';

        echo "<tr>";
        echo "<td>" . $i . "</td>";
        echo "<td>" . $row['concert_name'] . "</td>";
        echo "<td><img src='" . $row['img_concert'] . "' alt='Concert Image' width='100'></td>";
        echo "<td>" . date("d-m-Y", strtotime($row['concert_date'])) . " <br>" . date("H:i", strtotime($row['Start_time'])) . " - " . date("H:i", strtotime($row['End_time'])) . "</td>";
        echo "<td>" . $row['venue'] . "</td>";
        echo "<td>" . $row['ticket_info'] . "</td>"; // แสดงข้อมูลตั๋ว
        echo "<td class='poom-action'>
                <a class='btn btn-success' onclick='openAddTicketModal(" . $row['concert_id'] . ")'>Add Ticket</a>
                <a href='#' class='poom-edit' 
                   data-id='" . $row['concert_id'] . "' 
                   data-name='" . $row['concert_name'] . "' 
                   data-venue='" . $row['venue'] . "' 
                   data-date='" . $row['concert_date'] . "' 
                   data-Start_time='" . $row['Start_time'] . "' 
                   data-End_time='" . $row['End_time'] . "' 
                   data-description='" . $row['description'] . "' 
                   data-preview='" . $row['img_concert'] . "' 
                   data-bs-toggle='modal' data-bs-target='#editModal'>Edit</a>
                <a href='#' class='poom-del' onclick='confirmDelete(" . $row['concert_id'] . ")'>Del</a>
              </td>";
        echo "</tr>";

        // เพิ่มลำดับของ Concert ID
        $i++;
    }
} else {
    echo "<tr><td colspan='7'>ไม่พบข้อมูล</td></tr>";
}
?>

<script>// ฟังก์ชันเปิด modal และอัปเดตข้อมูล
document.querySelectorAll('.poom-edit').forEach(button => {
    button.addEventListener('click', function () {
        const concertId = this.getAttribute('data-id');
        const concertName = this.getAttribute('data-name');
        const venue = this.getAttribute('data-venue');
        const concertDate = this.getAttribute('data-date');
        const startTime = this.getAttribute('data-Start_time');
        const endTime = this.getAttribute('data-End_time');
        const description = this.getAttribute('data-description');
        const imagePreview = this.getAttribute('data-preview');

        // ตั้งค่าใน modal
        document.getElementById('concert_id').value = concertId;
        document.getElementById('concert_name').value = concertName;
        document.getElementById('venue').value = venue;
        document.getElementById('concert_date').value = concertDate;
        document.getElementById('Start_time').value = startTime;
        document.getElementById('End_time').value = endTime;
        document.getElementById('description').value = description;

        // อัปเดตการแสดงภาพตัวอย่าง
        const previewElement = document.getElementById('previews');
        if (imagePreview) {
            previewElement.src = imagePreview;
            previewElement.style.display = 'block';
        } else {
            previewElement.style.display = 'none';
        }
    });
});</script>