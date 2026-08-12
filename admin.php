<?php
include 'db_connection.php';
session_start();
// กำหนดค่าเริ่มต้นให้ $isSearchMode เพื่อป้องกัน Undefined Variable
$isSearchMode = false;

$searchQuery = "";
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
} 
else {
    $sql = "SELECT concerts.*, 
                GROUP_CONCAT(CONCAT(tickets.ticket_type, ' ', tickets.price, ' ', tickets.available_quantity ) SEPARATOR '<br>') AS ticket_info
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
?>
<!DOCTYPE html>
<html>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Manage Concert</title>
<!-- <meta name="description" content="">
<meta name="viewport" content="width=device-width, initial-scale=1"> -->
<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="css/Styles-main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<body>

    <header class="p-3 mb-3 ">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <div >
                    <a href="index.php" class="mma"><h1>The Concert</h1></a>
                </div>
                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                    <li><a href="#" class="nav-link px-2 link-secondary"></a></li>
                    <li><a href="#" class="nav-link px-2 link-body-emphasis"></a></li>
                    <li><a href="#" class="nav-link px-2 link-body-emphasis"></a></li>
                    <li><a href="#" class="nav-link px-2 link-body-emphasis"></a></li>
                </ul>

                <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search">
                    <input type="search" class="form-control" id="searchInput" placeholder="Search..."
                        aria-label="Search" onkeyup="searchConcertsAdmin()">
                </form>
                <div class="dropdown text-end">
                    <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <?php if (isset($_SESSION['id_account'])): ?>
                        <li><a class="dropdown-item" href="log/profile.php">👤 โปรไฟล์ของฉัน</a></li>

                        <?php if ($_SESSION['role_account'] === 'ADMIN'): ?>
                        <li><a class="dropdown-item" href="admin.php">⚙️ จัดการระบบ</a></li>
                        <?php endif; ?>

                        <li><a class="dropdown-item" href="../conc/Booking/booking_history.php">📜 ประวัติการจอง</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="log/logout.php">🚪 ออกจากระบบ</a></li>
                        <?php else: ?>
                        <li><a class="dropdown-item" href="log/login.php">🔑 เข้าสู่ระบบ</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
    </header>
    <!-- main -->
    <main>
        <div class="container">
            <div>
                <!-- Form สำหรับ Add Concert -->
                <form class="forme" id="addConcertForm" action="add_concert.php" method="POST"
                    enctype="multipart/form-data">
                    <div class="chidkwa">
                        <Button class="poom-add" type="submit">Add Concert</Button>
                    </div>
                    <div class="half left cf">
                        <input type="text" name="concert_name" placeholder="Name concert" required>
                        <input type="text" name="venue" placeholder="Location">
                        <input type="date" name="concert_date" placeholder="Date" required>
                        <div class="half left cf"><input type="time" name="start_time" required></div>
                        <div class="half right cf"><input type="time" name="end_time" required></div>
                    </div>
                    <div class="half right cf">
                        <textarea name="description" placeholder="Description"></textarea>
                        <div class="UploadIMG">
                            <div class="preview-img">
                                <img id="addConcertPreview" src="" alt="Image preview"
                                    style="width: 100%; height: 80%;">
                            </div>
                            <div class="imgbutton">
                                <label for="add_concert_img" class="custom-file-upload">Upload Image *</label>
                                <input type="file" name="ticket_imgfile" id="add_concert_img"
                                    accept=".jpg,.png,.jpeg,.avif,.webp" required onchange="previewAddConcertImage()">
                            </div>
                        </div>
                    </div>
                </form>
            </div>


            <!-- Modal Edit Concert -->
            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Concert</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="edit_concert.php" method="POST" class="forme" enctype="multipart/form-data">
                                <input type="hidden" id="concert_id" name="concert_id">
                                <div class="half left cf">
                                    <input type="text" id="concert_name" name="concert_name" placeholder="Name concert"
                                        required autofocus>
                                    <input type="text" id="venue" name="venue" placeholder="Location">
                                    <input type="date" class="editdate" id="concert_date" name="concert_date"
                                        placeholder="Date" required>
                                    <div class="half left cf"><input type="time" name="start_time" id="Start_time"
                                            required>
                                    </div>
                                    <div class="half right cf"><input type="time" name="end_time" id="End_time"
                                            required>
                                    </div>
                                    <!-- <input type="hidden" id="price" name="price" placeholder="Price" required> -->
                                </div>
                                <div class="half right cf">
                                    <textarea name="description" id="description" placeholder="Description"></textarea>
                                    <div class="UploadIMG">
                                        <div class="preview-img">
                                            <img id="previews" src="" alt="Image preview"
                                                style="width: 100%; height: 80%;">
                                        </div>
                                        <div class="imgbutton">
                                            <label for="ticket_imgfile" class="custom-file-upload">Upload Image
                                                *</label>
                                            <input type="file" name="ticket_imgfile" id="ticket_imgfile"
                                                accept=".jpg,.png,.jpeg,.avif,.webp"
                                                onchange="previewEditConcertImage()">
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Add Ticket -->
            <div class="modal fade" id="addTicketModal" tabindex="-1" aria-labelledby="addTicketModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addTicketModalLabel">Add Ticket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="addTicketForm" action="add_ticket.php" method="POST">
                                <input type="hidden" id="concert_id_AddTicket" name="concert_id">

                                <div class="mb-3">
                                    <label for="ticket_type" class="form-label">Ticket Type</label>
                                    <input type="text" class="form-control" id="ticket_type" name="ticket_type"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="number" class="form-control" id="price" name="price" required>
                                </div>

                                <div class="mb-3">
                                    <label for="available_quantity" class="form-label">Available Quantity</label>
                                    <input type="number" class="form-control" id="available_quantity"
                                        name="available_quantity" required>
                                </div>

                                <button type="submit" class="btn btn-success">Save</button>

                            </form>
                            <hr>
                            <h5>Existing Tickets</h5>
                            <ul id="ticket_List">
                                <!-- รายการตั๋วจะถูกโหลดมาที่นี่ -->
                            </ul>

                        </div>

                    </div>
                </div>
            </div>

    </main>
    <div class="container">
        <table class="edittable" id="concertTable">
            <thead>
                <tr>
                    <th style="width: 5%;">Concert ID</th>
                    <th style="width: 22%;">Concert Name</th>
                    <th style="width: 12%;">Concert Image</th>
                    <th style="width: 12%;">Concert Date</th>
                    <th style="width: 12%;">Location</th>
                    <th style="width: 15%;">Ticket/Price/amount</th> <!-- New Ticket Column -->
                    <th style="width: 20%;">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php
                    $i = $offset + 1; // กำหนดลำดับให้ต่อเนื่องทุกหน้า
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $i . "</td>";
                            echo "<td>" . $row['concert_name'] . "</td>";
                            echo "<td><img src='" . $row['img_concert'] . "' alt='Concert Image' width='100'></td>";
                            echo "<td>" . date("d-m-Y", strtotime($row['concert_date'])) . " <br>" . date("H:i", strtotime($row['Start_time'])) . " - " . date("H:i", strtotime($row['End_time'])) . "</td>";
                            echo "<td>" . $row['venue'] . "</td>";
                            
                            // การแสดงข้อมูลตั๋วในช่องเดียว
                            echo "<td class='ticket-column'>";
                            // เช็คว่า $row['ticket_info'] มีข้อมูลหรือไม่
                                    if ($row['ticket_info']) {
                                    // แทนที่ราคาใน ticket_info ด้วยการใช้ intval()
                                    $ticket_info = $row['ticket_info'];
                                    $ticket_info = preg_replace_callback('/(\d+\.\d{2})/', function($matches) {
                                        return intval($matches[0]);  // แปลงราคาที่มีทศนิยมให้เป็นจำนวนเต็ม
                                    }, $ticket_info);            
                                    echo $ticket_info;  // แสดงข้อมูลตั๋วที่แปลงแล้ว
                                    } else {
                                    echo "<p>No tickets available</p>";  // ถ้าไม่มีตั๋ว
                                    }
                            echo "</td>";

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
                            $i++;
                        }
                    } else {
                        echo "<tr><td colspan='7'>ไม่พบข้อมูล</td></tr>";
                    }
                ?>
            </tbody>
        </table>

        <!-- Pagination Control -->
        <?php if (!$isSearchMode): // ซ่อน pagination ถ้าเป็นโหมดค้นหา ?>
        <nav id="pagination">
            <ul class="pagination">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo ($page - 1); ?>">Previous</a>
                </li>
                <?php endif; ?>

                <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <li class="page-item <?php if ($p == $page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $p; ?>"><?php echo $p; ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo ($page + 1); ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>


    </div>

    </div>

    <script src="js/admin.js"></script>

</body>

</html>