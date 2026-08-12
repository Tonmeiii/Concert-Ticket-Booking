<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connection.php';

if (isset($_GET['concert_id'])) {
    $concert_id = $_GET['concert_id'];

    // ใช้ Prepared Statement ป้องกัน SQL Injection
    $stmt = $conn->prepare("SELECT ticket_type, price, available_quantity FROM tickets WHERE concert_id = ?");
    $stmt->bind_param("i", $concert_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // สร้างตารางพร้อม CSS
    $tickets_html = "<style>
                        table {
                            width: 95%; /* ปรับขนาดให้เล็กลง */
                            border-collapse: collapse;
                            margin: 0px; /* ขยับตารางไปทางซ้าย */
                            font-size: 18px;
                            text-align: center;
                        }
                        th, td {
                            padding: 10px;
                        }
                        th {
                            background-color: #f4f4f4;
                            font-weight: bold;
                        }
                        tr:nth-child(even) {
                            background-color: #f9f9f9;
                        }
                    </style>";

    $tickets_html .= "<table>
                        <tr>
                            <th>ประเภทตั๋ว</th>
                            <th>ราคา (บาท)</th>
                            <th>จำนวนคงเหลือ</th>
                        </tr>";

    if ($result->num_rows > 0) {
        while ($ticket = $result->fetch_assoc()) {
            $tickets_html .= "<tr>
                                <td>{$ticket['ticket_type']}</td>
                                <td>{$ticket['price']}</td>
                                <td>{$ticket['available_quantity']}</td>
                              </tr>";
        }
    } else {
        $tickets_html .= "<tr><td colspan='3' style='text-align:center;'>ไม่มีตั๋ว</td></tr>";
    }

    $tickets_html .= "</table>";

    echo $tickets_html;

    // ปิด Statement และ Connection
    $stmt->close();
    $conn->close();
}
?>
