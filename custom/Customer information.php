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

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET['search_query'])) {
        $search_query = trim($_GET['search_query']);
    }

    if (isset($_GET['search_type'])) {
        $search_type = $_GET['search_type'];
    }

    // Ensure search_type is not empty before using it in the query
    if (!empty($search_type)) {
        $query = "SELECT Customer_ID, CustumeName, lastName, Phone_number, Room_mumber FROM customerinformation WHERE $search_type LIKE '%$search_query%'";
    } else {
        $query = "SELECT Customer_ID, CustumeName, lastName, Phone_number, Room_mumber FROM customerinformation";
    }
} else {
    $query = "SELECT Customer_ID, CustumeName, lastName, Phone_number, Room_mumber FROM customerinformation";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลลูกค้า</title>
    <link rel="stylesheet" href="../sty.css">
</head>
<body>
<!-- Navbar -->
<div class="navbar">
    <a href="../custom/Customer information.php">ข้อมูลลูกค้า</a>
    <a href="../room/room information.php">ข้อมูลห้องพัก</a>
    <a href="../rental/rental_information.php">ข้อมูลการเช่าห้อง</a>
    <a href="../report.php">รายงานห้องว่าง</a>
    <a href="../generate_receipt.php">แจ้งยอดชำระ</a>
    <a href="../login.php" class="logout">ออกจากระบบ</a>
</div>

<main class="form-signin w-100 m-auto">
    <div>
        <h1 class="h3 mb-3 fw-normal"><center>ข้อมูลลูกค้า</center></h1>

        <!-- Dropdown for Add Data -->
        <div class="dropdown">
            <button class="dropdown-button">เพิ่มข้อมูล</button>
            <div class="dropdown-content">
                <a href="addcustomer.php">เพิ่มข้อมูลลูกค้า</a>
                <a href="../room/add.php">เพิ่มข้อมูลห้อง</a>
                <a href="../rental/add_rental.php">เพิ่มข้อมูลเช่าห้อง</a>
            </div>
        </div>
        
        <button onclick="window.location.href='../menu.php';" class="btn-ta">กลับ</button>

        <br><br><br>

        <!-- Search Form -->
        <div class="search-container">
            <form method="GET" action="">
                <select name="search_type" class="search-input">
                    <option value="Customer_ID" <?php if($search_type == 'Customer_ID') echo 'selected'; ?>>รหัสลูกค้า</option>
                    <option value="CustumeName" <?php if($search_type == 'CustumeName') echo 'selected'; ?>>ชื่อลูกค้า</option>
                    <option value="Room_mumber" <?php if($search_type == 'Room_mumber') echo 'selected'; ?>>เลขห้อง</option>
                </select>
                <input type="text" name="search_query" class="search-input" placeholder="ค้นหา..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" class="search-button">ค้นหา</button>
            </form>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>รหัสลูกค้า</th>
                <th>ชื่อลูกค้า</th>
                <th>นามสกุล</th>
                <th>เบอร์โทร</th>
                <th>เลขห้อง</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
<?php if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><a href="../view_customer_details.php?id=<?php echo $row['Customer_ID']; ?>">A<?php echo $row['Customer_ID']; ?></a></td>
            <td><?php echo $row['CustumeName']; ?></td>
            <td><?php echo $row['lastName']; ?></td>
            <td><?php echo $row['Phone_number']; ?></td>
            <td><?php echo $row['Room_mumber']; ?></td>
            <td>
                <div class="action-buttons">
                    <button type="button" class="btn btn-update" onclick="window.location.href='updatecustomer.php?id=<?php echo $row['Customer_ID']; ?>';">เเก้ไข</button>
                    <button type="button" class="btn btn-delete" onclick="if(confirm('คุณแน่ใจหรือว่าต้องการลบข้อมูลนี้?')) { window.location.href='deletecustomer.php?Customer_ID=<?php echo $row['Customer_ID']; ?>'; }">ลบ</button>
                </div>
            </td>
        </tr>
<?php }
} else { ?>
    <tr>
        <td colspan="6" class="no-data">ไม่พบข้อมูล</td>
    </tr>
<?php } ?>
</tbody>
    </table>
</main>
</body>
</html>
