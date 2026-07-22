<?php
// เชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// เช็คว่ากรองแบบไหน
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// ปรับคำสั่ง SQL ตามตัวกรอง
$query = "SELECT ci.Customer_ID, ci.CustumeName, ci.lastName, 
                 ri.rental_end_date, 
                 DATEDIFF(CURDATE(), ri.rental_end_date) AS overdue_days
          FROM customerinformation ci
          JOIN rental_information ri ON ci.Customer_ID = ri.customer_id";

if ($filter === 'overdue') {
    $query .= " WHERE DATEDIFF(CURDATE(), ri.rental_end_date) > 0"; // เฉพาะเกินกำหนด
} elseif ($filter === 'not_overdue') {
    $query .= " WHERE DATEDIFF(CURDATE(), ri.rental_end_date) <= 0"; // เฉพาะยังไม่เกินกำหนด
}

$result = $conn->query($query);

if (!$result) {
    die("Error executing query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบออกใบเสร็จ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .btn {
            padding: 8px 12px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .navbar {
    background-color: #007BFF; /* Blue color */
    overflow: hidden;
    padding: 10px 0;
}

.navbar a {
    float: left;
    display: block;
    color: #ffffff;
    text-align: center;
    padding: 14px 20px;
    text-decoration: none;
    font-size: 17px;
}

.navbar a:hover {
    background-color: #0056b3;
    color: white;
}

.navbar .logout {
    float: right;
    background-color: #dc3545; /* Red for logout */
    color: white;
}

/* Dropdown styles */
.dropdown {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
}

.dropdown-button {
    background-color: #2196F3; /* Blue color */
    color: white;
    padding: 10px 15px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.dropdown-button:hover {
    background-color: #1976D2; /* Darker blue on hover */
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    z-index: 1;
    border-radius: 5px;
}

.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    border-bottom: 1px solid #ddd;
}

.dropdown-content a:hover {
    background-color: #f1f1f1;
}

.dropdown:hover .dropdown-content {
    display: block;
}

    </style>
</head>
<body>
<div class="navbar">
    <a href="custom/Customer information.php">ข้อมูลลูกค้า</a>
    <a href="room/room information.php">ข้อมูลห้องพัก</a>
    <a href="rental/rental_information.php">ข้อมูลการเช่าห้อง</a>
    <a href="report.php">รายงานห้องว่าง</a>
    <a href="generate_receipt.php">แจ้งยอดชำระ</a>
    <a href="login.php" class="logout">ออกจากระบบ</a>
</div><br>

<!-- ปุ่มสำหรับเลือกแสดงข้อมูล -->
<div class="buttons">
    <a href="?filter=all" class="btn">ทั้งหมด</a>
    <a href="?filter=overdue" class="btn">เกินกำหนด</a>
    <a href="?filter=not_overdue" class="btn">ยังไม่เกินกำหนด</a>
</div>

    <h1 style="text-align: center;">ระบบออกใบเสร็จ</h1>
    <table>
    <thead>
        <tr>
            <th>รหัสลูกค้า</th>
            <th>ชื่อลูกค้า</th>
            <th>นามสกุล</th>
            <th>วันที่เกินกำหนด</th>
            <th>วันที่ต้องชำระเงิน</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td>A<?php echo $row['Customer_ID']; ?></td>
                <td><?php echo $row['CustumeName']; ?></td>
                <td><?php echo $row['lastName']; ?></td>
                <td>
                    <?php 
                    // ถ้าเกินกำหนดแสดงจำนวนวันที่เกิน
                    echo $row['overdue_days'] > 0 ? $row['overdue_days'] . " วัน" : "ยังไม่เกินกำหนด"; 
                    ?>
                </td>
                <td><?php echo isset($row['rental_end_date']) ? htmlspecialchars(date('d/m/Y', strtotime($row['rental_end_date']))) : '-'; ?></td>

                <td>
                    <a class="btn" href="receipt.php?id=<?php echo $row['Customer_ID']; ?>">สร้างใบเจ้งยอด</a>
                </td>
                <td>
                    <a class="btn" href="gg.php?id=<?php echo $row['Customer_ID']; ?>">สร้างใบเสร็จ</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>

<?php
$conn->close();
?>
