<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connection.php';

// ดึงข้อมูลจากตาราง
$sql = "SELECT * FROM concerts";
$result = $conn->query($sql);
?>
<!DOCTYPE html>

<html>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Wepsite</title>
<meta name="description" content="">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/ticket.css">
<link rel="stylesheet" href="css/Stylee-main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body style="background-color: #000;">

    <header class="p-3 mb-3 ">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <div class="menu-bar" style="color: #fff;">
                    <h1>The Concert</h1>
                </div>
                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                    <li><a href="#" class="nav-link px-2 link-secondary"></a></li>
                    <li><a href="#" class="nav-link px-2 link-body-emphasis"></a></li>
                    <li><a href="#" class="nav-link px-2 link-body-emphasis"></a></li>
                    <li><a href="#" class="nav-link px-2 link-body-emphasis"></a></li>
                </ul>

                <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search">
                    <input type="search" class="form-control" placeholder="Search..." aria-label="Search">
                </form>
                <div class="dropdown text-end">
                    <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
                    </a>
                    <ul class="dropdown-menu text-small" style="">
                        <li><a class="dropdown-item" href="../conc/log/login.php">login</a></li>
                        <li><a class="dropdown-item" href="admin.php">admin</a></li>
                        <li><a class="dropdown-item" href="../conc/Booking/booking_history.php">Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#">Sign out</a></li>
                    </ul>
                </div>

            </div>
    </header>
    <!-- main -->
    <main>
        <!-- slider -->
        <div id="concertCarousel" class="carousel slide mb-3" data-bs-ride="carousel" data-bs-interval="4000"
            style="max-width: 100%; margin: 0 100px auto; ">
            <h3 class="text-white text-center mb-8">แนะนำสำหรับคุณ</h3>
            <div class="carousel-inner">
                <?php
        // ดึงข้อมูลคอนเสิร์ตที่ del_concert = 0
        $sqlCarousel = "SELECT * FROM concerts WHERE del_concert = 0 ORDER BY concert_date DESC";
        $carouselResult = $conn->query($sqlCarousel);

        $concerts = [];
        while ($row = $carouselResult->fetch_assoc()) {
            $concerts[] = $row;
        }

        // แบ่งข้อมูลเป็นกลุ่มละ 5 การ์ดต่อ Slide
        $chunkedConcerts = array_chunk($concerts, 5);
        $activeClass = "active"; 

        foreach ($chunkedConcerts as $group) {
            echo '<div class="carousel-item ' . $activeClass . '">';
            echo '    <div class="container">';
            echo '        <div class="row flex-nowrap justify-content-center">';

            foreach ($group as $concertRow) {
                echo '            <div class="col-auto d-flex justify-content-center">';
                echo '                <a href="concert_detail.php?id=' . $concertRow['concert_id'] . '" class="text-decoration-none">';
                echo '                    <div class="card mx-2 p-2" style="width: 16rem; background-color: #1B181A; color: white; border-radius: 15px;">';
                echo '                        <img src="' . $concertRow['img_concert'] . '" class="card-img-top" alt="' . htmlspecialchars($concertRow['concert_name']) . '" style="height: 250px; object-fit: cover; border-radius: 15px;">';
                echo '                        <div class="card-body">';
                echo '                            <p class="concert-title-V2">' . htmlspecialchars($concertRow['concert_name']) . '</p>';
                echo '                            <div class="concert-date"><i class="_icon-d icon-cal"></i> <b>' . date("j M Y", strtotime($concertRow['concert_date'])) . '</b></div>';
                echo '                            <div class="concert-date"><i class="_icon-d icon-time"></i> <b>' . date("H:i", strtotime($concertRow['Start_time'])) . ' - ' . date("H:i", strtotime($concertRow['End_time'])) . '</b></div>';
                echo '                            <div class="card-text text-info"><i class="_icon-d icon-location"></i> ' . htmlspecialchars($concertRow['venue']) . '</div>';
                echo '                        </div>';
                echo '                    </div>';
                echo '                </a>';
                echo '            </div>';
                
            }

            echo '        </div>';
            echo '    </div>';
            echo '</div>';
            $activeClass = ""; 
        }
        if (empty($concerts)) {
            echo '<div class="carousel-item active">';
            echo '    <p class="text-white text-center">ไม่พบข้อมูลคอนเสิร์ต</p>';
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
        <!-- slider end -->
        <!-- Ticket  -->
        <div class="container">

            <!-- menu -->
            <!-- <div class="border-bottom mt-3 mb-3""></div>
          <div class="event-nav">
            <div class="box-bar">
              <div class="row">
                <div class="menu1">
                  <a href="#" class="filter-group-date ">ทั้งหมด</a>
                  <a href="#" class="filter-group-date ">THAI MASS</a>
                  <a href="#" class="filter-group-date ">HIP-HOP</a>
                  <a href="#" class="filter-group-date ">K-POP</a>
                </div>
              </div>
            </div>  
          </div> -->
            <!-- menu end -->
            <!-- card -->
            <div class="concert-list" >
                <div class="row concert-list-bage ">
                    <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="col-lg-4">';
                        echo '<a href="concert_detail.php?id=' . $row['concert_id'] . '">';
                        echo '  <div class="item">';
                        echo '      <div class="row">';
                        echo '          <div class="col-5">';
                        echo '              <img alt="'  . '" src="' . $row['img_concert'] . '" class="img-thumb" width="150px" >';
                        echo '          </div>';
                        echo '          <div class="col-7">';
                        echo '              <div class="recom-detail-box">';
                        echo '                  <div class="concert-title">'. $row['concert_name'] . '</div>';
                        echo '                  <div class="concert-date"><i class="_icon-d icon-cal"></i> ' . date("j M Y", strtotime($row['concert_date'])) . '</div>';
                        echo '                  <div class="concert-date"><i class="_icon-d icon-time"></i> ' . date("H:i", strtotime($row['Start_time'])) . ' - ' . date("H:i", strtotime($row['End_time'])) . ' น.</div>';
                        echo '                  <div class="concert-local"><i class="_icon-d icon-location"></i> ' . $row['venue'] . '</div>';
                        echo '                  <div class="post-button">';
                        echo '                      <div class="concert-btn"><span>ซื้อบัตร</span></div>';
                        echo '                  </div>';
                        echo '              </div>';
                        echo '          </div>';
                        echo '      </div>';
                        echo '  </div>';
                        echo '  </a>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>ไม่พบข้อมูลคอนเสิร์ต</p>';
                }
                ?>
                </div>
            </div>
    </main>
    <script src="/js/admin.js"></script>
</body>

</html>