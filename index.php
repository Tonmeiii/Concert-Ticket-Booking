<?php
ini_set('session.cookie_lifetime', 0);
session_start();
include 'db_connection.php';
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> The Concert</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/ticket.css">
    <link rel="stylesheet" href="css/Stylee-main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body style="background-color: #000;">
    <header class="concert-header">
        <div class="container">
            <div class="header-content">
                <!-- ✅ โลโก้ -->
                <a href="index.php" class="logo">
                    <!-- <img src="img/logo.png" alt="Concert Logo"> -->
                    <h1 class="logo-text">The Concert</h1>
                </a>

                <!-- ✅ เมนูนำทาง -->
                <nav class="nav-links">
                    <a href="index.php" class="nav-item">หน้าแรก</a>
                    <a href="upcoming.php" class="nav-item">🎤 คอนเสิร์ต</a>
                    <a href="about.php" class="nav-item">📅 เกี่ยวกับเรา</a>
                    <a href="contact.php" class="nav-item">📞 ติดต่อเรา</a>
                </nav>

                <!-- ✅ ช่องค้นหา -->
                <div class="search-box">
                    <input type="text" id="search" class="form-control" placeholder="🔍 ค้นหาคอนเสิร์ต...">
                </div>

                <!-- ✅ โปรไฟล์ (Dropdown) -->
                <div class="dropdown profile-menu">
                    <a href="#" class="profile-btn dropdown-toggle" id="profileDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://github.com/mdo.png" alt="Profile" class="profile-img">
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
        </div>
    </header>

    <!-- ✅ SECTION: แนะนำสำหรับคุณ -->
    <section class="recommended-section">


       <!-- ✅ Carousel -->
       <div id="concertCarousel" class="carousel slide mb-4" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-inner">
        <h3 class="text-white text-center">🎶 แนะนำสำหรับคุณ 🎶</h3>
        <?php
        $sqlCarousel = "SELECT c.concert_id, c.concert_name, c.venue, c.concert_date, c.img_concert, 
                               COALESCE(SUM(t.available_quantity), 0) AS total_available_quantity
                        FROM concerts c
                        LEFT JOIN tickets t ON c.concert_id = t.concert_id
                        WHERE c.del_concert = 0
                        GROUP BY c.concert_id, c.concert_name, c.venue, c.concert_date, c.img_concert
                        ORDER BY c.concert_date DESC";
        $carouselResult = $conn->query($sqlCarousel);

        $concerts = [];
        while ($row = $carouselResult->fetch_assoc()) {
            // ตรวจสอบวันที่คอนเสิร์ต ถ้าเป็นวันที่ผ่านมาแล้ว จะไม่ให้แสดง
            if (strtotime($row['concert_date']) >= strtotime(date("Y-m-d"))) {
                $concerts[] = $row;
            }
        }

        // แบ่งคอนเสิร์ตออกเป็นกลุ่มๆ เพื่อนำไปแสดงใน carousel
        $chunkedConcerts = array_chunk($concerts, 5);
        $activeClass = "active";

        foreach ($chunkedConcerts as $group) {
            echo '<div class="carousel-item ' . $activeClass . '">';
            echo '    <div class="container">';
            echo '        <div class="row flex-nowrap justify-content-center">';
            foreach ($group as $concertRow) {
                echo '            <div class="col-auto d-flex justify-content-center">';
                if ($concertRow['total_available_quantity'] > 0) {
                    echo '                <a href="concert_detail.php?id=' . $concertRow['concert_id'] . '" class="text-decoration-none">';
                } else {
                    echo '                <div class="sold-out-block">';
                }
                echo '                    <div class="card mx-2 p-2" style="width: 16rem; background-color: #1B181A; color: white; border-radius: 15px;">';
                echo '                        <img src="' . $concertRow['img_concert'] . '" class="card-img-top" alt="' . htmlspecialchars($concertRow['concert_name']) . '" style="height: 250px; object-fit: cover; border-radius: 15px;">';
                echo '                        <div class="card-body">';
                echo '                            <p class="concert-title-V2">' . htmlspecialchars($concertRow['concert_name']) . '</p>';
                echo '                            <div class="concert-date"><i class="_icon-d icon-cal"></i> <b>' . date("j M Y", strtotime($concertRow['concert_date'])) . '</b></div>';
                echo '                            <div class="card-text text-info"><i class="_icon-d icon-location"></i> ' . htmlspecialchars($concertRow['venue']) . '</div>';
                if ($concertRow['total_available_quantity'] == 0) {
                    echo '                            <div class="concert-btn sold-out-btn text-black"><span>Sold Out</span></div>';
                }
                echo '                        </div>';
                echo '                    </div>';
                if ($concertRow['total_available_quantity'] > 0) {
                    echo '                </a>';
                } else {
                    echo '                </div>';
                }
                echo '            </div>';
            }
            echo '        </div>';
            echo '    </div>';
            echo '</div>';
            $activeClass = "";
        }

        // ถ้าไม่พบข้อมูลคอนเสิร์ตที่ยังไม่หมดเขต
        if (empty($concerts)) {
            echo '<div class="carousel-item active">';
            echo '    <p class="text-white text-center">❌ ไม่มีคอนเสิร์ตที่ยังไม่หมดเขต</p>';
            echo '</div>';
        }
        ?>
    </div>

    <!-- Navigation controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#concertCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#concertCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>



        <!-- ✅ คอนเทนต์เพิ่มเติม
    <div class="container text-center mt-4">
        <h4 class="text-white">🔥 คอนเสิร์ตที่กำลังมาแรง 🔥</h4>
        <p class="text-white">พบกับคอนเสิร์ตสุดพิเศษที่ทุกคนกำลังพูดถึง!</p>
    </div> -->
    </section>

    <!-- ✅ คอนเทนต์แสดงผล -->
    <div class="container">
        <div class="concert-list">
            <div class="row concert-list-bage" id="concert-data">
                <!-- ข้อมูลคอนเสิร์ตจะถูกโหลดจาก AJAX -->
            </div>
        </div>
    </div>
    </main>

    <script>
    $(document).ready(function() {
        function load_data(query = '') {
            $.ajax({
                url: "search_concerts.php",
                method: "POST",
                data: {
                    query: query
                },
                success: function(data) {
                    $("#concert-data").html(data);
                    if (query.trim() !== "") {
                        $("#concertCarousel").hide(); // ซ่อน Carousel เมื่อพิมพ์ค้นหา
                    } else {
                        $("#concertCarousel").show(); // แสดง Carousel เมื่อเคลียร์ช่องค้นหา
                    }
                }
            });
        }

        // ✅ โหลดข้อมูลทั้งหมดเมื่อเปิดหน้าเว็บ
        load_data();

        // ✅ ค้นหาแบบ Live Search
        $("#search").on("keyup", function() {
            let query = $(this).val();
            load_data(query);
        });
    });
    </script>
</body>

</html>