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

// Prepare the SQL query with placeholder
$query = "SELECT rental_information.*, 
       `room information`.Room_price,
       IF(rental_information.rental_end_date < CURDATE() AND rental_information.payment_status != 'ชำระเงินแล้ว', 
          'ยังไม่จ่าย', rental_information.payment_status) AS payment_status_display
FROM rental_information
LEFT JOIN `room information` 
ON rental_information.room_number = `room information`.Room_mumber
";


if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET['search_query'])) {
        $search_query = trim($_GET['search_query']);
    }

    if (isset($_GET['search_type'])) {
        $search_type = $_GET['search_type'];
    }

    // Ensure search_type is not empty and valid before using it in the query
    if (!empty($search_type) && in_array($search_type, ['rental_id', 'room_number', 'customer_id',])) {
        $query .= " WHERE $search_type LIKE ?";
    }

    $stmt = $conn->prepare($query);

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    if (!empty($search_type)) {
        $search_param = "%$search_query%";
        $stmt->bind_param('s', $search_param);
    }

    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($query);
}
?>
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

// ตรวจสอบว่าได้ส่งข้อมูลมาหรือไม่
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rental_id = $_POST['rental_id'];
    $customer_id = $_POST['customer_id'];
    $payment_status = $_POST['payment_status'];
    $payment_method = $_POST['payment_method'];
    $due_date = $_POST['due_date'];

    // Update ข้อมูลการชำระเงิน
    $query = "UPDATE rental_information
              SET payment_status = ?, payment_method = ?, rental_end_date = ?
              WHERE rental_id = ? AND customer_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssii', $payment_status, $payment_method, $due_date, $rental_id, $customer_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('ข้อมูลการเช่าห้องได้ถูกอัปเดต'); window.location.href='../generate_receipt.php';</script>";
    } else {
        echo "<script>alert('ไม่สามารถอัปเดตข้อมูลได้'); window.location.href='../generate_receipt.php';</script>";
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลการเช่าห้อง</title>
    <link rel="stylesheet" href="../sty.css">
</head>
<body>
<div class="navbar">
    <a href="../custom/Customer information.php">ข้อมูลลูกค้า</a>
    <a href="../room/room information.php">ข้อมูลห้องพัก</a>
    <a href="rental_information.php">ข้อมูลการเช่าห้อง</a>
    <a href="../report.php">รายงานห้องว่าง</a>
    <a href="../generate_receipt.php">แจ้งยอดชำระ</a>
    <a href="../login.php" class="logout">ออกจากระบบ</a>
</div>

<main class="form-signin">
<div>
        <h1 class="h3 mb-3 fw-normal"><center>ข้อมูลการเช่าห้อง</center></h1>

        <!-- Dropdown for Add Data -->
        <div class="dropdown">
            <button class="dropdown-button">เพิ่มข้อมูล</button>
            <div class="dropdown-content">
                <a href="../custom/addcustomer.php">เพิ่มข้อมูลลูกค้า</a>
                <a href="../room/add.php">เพิ่มข้อมูลห้อง</a>
                <a href="../rental/add_rental.php">เพิ่มข้อมูลการเช่า</a>
            </div>
        </div>
        
        <button onclick="window.location.href='../menu.php';" class="btn-ta">กลับ</button>

        <br>
    <h1>ข้อมูลการเช่าห้อง</h1>

    <div class="search-container">
        <form method="GET" action="">
            <select name="search_type" class="search-input">
                <option value="rental_id" <?php if ($search_type == 'rental_id') echo 'selected'; ?>>หมายเลขการเช่า</option>
                <option value="room_number" <?php if ($search_type == 'room_number') echo 'selected'; ?>>หมายเลขห้อง</option>
                <option value="customer_id" <?php if ($search_type == 'customer_id') echo 'selected'; ?>>รหัสลูกค้า</option>
               
            </select>
            <input type="text" name="search_query" class="search-input" placeholder="ค้นหา..." value="<?php echo htmlspecialchars($search_query); ?>">
            <button type="submit" class="search-button">ค้นหา</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>หมายเลขการเช่า</th>
                <th>หมายเลขห้อง</th>
                <th>รหัสลูกค้า</th>
                <th>วันที่เช่า</th>
                <th>วันที่ต้องชำระเงิน</th>
                <th>สถานะการเช่า</th>
                <th>ราคาห้อง</th>
                <th>สถานะการชำระเงิน</th>
                <th>วิธีการชำระเงิน</th>
                <th>หมายเหตุ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <tr>
                        <td><?php echo $row['rental_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['room_number']); ?></td>
                        <td>A<?php echo htmlspecialchars($row['customer_id']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($row['rental_start_date']))); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($row['rental_end_date']))); ?></td>



                        <td><?php echo htmlspecialchars($row['rental_status']); ?></td>
                        <td><?php echo htmlspecialchars($row['Room_price']); ?></td>
                        <td>
    <?php 
    if (isset($row['payment_status_display'])) {
        echo htmlspecialchars($row['payment_status_display']);
    } else {
        echo 'ไม่ระบุสถานะ'; // แสดงข้อความเมื่อไม่มีค่า
    }
    ?>
</td>

                        <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                        <td><?php echo htmlspecialchars($row['notes']); ?></td>
                        
                        <td>
                            <button type="button" class="btn btn-update" onclick="window.location.href='update_rental.php?id=<?php echo urlencode($row['rental_id']); ?>';">แก้ไข</button>
                            <button type="button" class="btn btn-delete" onclick="if(confirm('คุณแน่ใจหรือว่าต้องการลบข้อมูลนี้?')) { window.location.href='delete_rental.php?Rental_ID=<?php echo urlencode($row['rental_id']); ?>'; }">ลบ</button>
                        </td>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='11' class='no-data'>ไม่พบข้อมูล</td></tr>";
            }
            ?>
        </tbody>
    </table>
</main>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
