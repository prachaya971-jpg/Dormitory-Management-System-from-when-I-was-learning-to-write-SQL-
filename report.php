<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search_query = "";
$search_type = "";
$status_filter = ""; // ตัวกรองสถานะห้อง

// ตรวจสอบและรับค่าตัวกรองจาก GET
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET['status_filter'])) {
        $status_filter = $_GET['status_filter']; // รับค่าจาก URL
    }
}

// สร้างคำสั่ง SQL พื้นฐาน
$query = "SELECT r.Room_mumber, r.Room_price, r.Type_code, 
          IF(c.Room_mumber IS NULL, 'ว่าง', 'ไม่ว่าง') AS room_status 
          FROM `room information` r
          LEFT JOIN `customerinformation` c ON r.Room_mumber = c.Room_mumber";

$where_conditions = []; // เก็บเงื่อนไข WHERE
$params = []; // เก็บค่าพารามิเตอร์สำหรับ bind
$types = ""; // ระบุชนิดข้อมูลสำหรับ bind_param

// เพิ่มเงื่อนไขกรองตามสถานะห้อง
if ($status_filter !== "" && $status_filter !== "all") {
    if ($status_filter == 'vacant') {
        $where_conditions[] = "c.Room_mumber IS NULL";
    } elseif ($status_filter == 'not_vacant') {
        $where_conditions[] = "c.Room_mumber IS NOT NULL";
    }
}

// รวมเงื่อนไขเข้าไปในคำสั่ง SQL
if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

// เพิ่มการจัดเรียงลำดับ
if ($status_filter == 'vacant') {
    $query .= " ORDER BY room_status = 'ว่าง' DESC, r.Room_mumber ASC";
} elseif ($status_filter == 'not_vacant') {
    $query .= " ORDER BY room_status = 'ไม่ว่าง' DESC, r.Room_mumber ASC";
} else {
    $query .= " ORDER BY r.Room_mumber ASC"; // กรณีทั้งหมด
}

// เตรียมคำสั่ง SQL
$stmt = $conn->prepare($query);

// Bind พารามิเตอร์หากมี
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานห้องว่าง</title>
    <link rel="stylesheet" href="sty.css">
</head>
<body>
<div class="navbar">
    <a href="custom/Customer information.php">ข้อมูลลูกค้า</a>
    <a href="room/room information.php">ข้อมูลห้องพัก</a>
    <a href="rental/rental_information.php">ข้อมูลการเช่าห้อง</a>
    <a href="report.php">รายงานห้องว่าง</a>
    <a href="generate_receipt.php">แจ้งยอดชำระ</a>
    <a href="login.php" class="logout">ออกจากระบบ</a>
</div>

<main class="form-signin w-100 m-auto">
    <div>
        <h1 class="h3 mb-3 fw-normal"><center>ข้อมูลห้องพัก</center></h1>

        <!-- Buttons for Filtering -->
        <div class="filter-buttons">
    <a href="?status_filter=all" class="btn-ta">ทั้งหมด</a>
    <a href="?status_filter=vacant" class="btn-ta">ห้องว่าง</a>
    <a href="?status_filter=not_vacant" class="btn-ta">ห้องไม่ว่าง</a>
</div>
<br><br>



        <button onclick="window.location.href='menu.php';" class="btn-ta">กลับ</button>

        <br><br><br>

    <table>
        <thead>
            <tr>
                <th>หมายเลขห้อง</th>
                <th>ราคาห้อง</th>
                <th>รหัสประเภท</th>
                <th>สถานะห้อง</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['Room_mumber']); ?></td>
                        <td><?php echo htmlspecialchars($row['Room_price']); ?></td>
                        <td><?php echo htmlspecialchars($row['Type_code']); ?></td>
                        <td><?php echo htmlspecialchars($row['room_status']); ?></td>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='4' class='no-data'>No data found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</main>
</body>
</html>
