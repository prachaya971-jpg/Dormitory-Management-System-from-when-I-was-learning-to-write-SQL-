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
$query = "SELECT Room_mumber, Room_price, Type_code FROM `room information`";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET['search_query'])) {
        $search_query = trim($_GET['search_query']);
    }

    if (isset($_GET['search_type'])) {
        $search_type = $_GET['search_type'];
    }

    // Ensure search_type is not empty and valid before using it in the query
    if (!empty($search_type) && in_array($search_type, ['Room_mumber', 'Type_code'])) {
        $query .= " WHERE $search_type LIKE ?";
    }

    $stmt = $conn->prepare($query);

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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลห้องพัก</title>
    <link rel="stylesheet" href="../sty.css">
</head>
<body>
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
        <h1 class="h3 mb-3 fw-normal"><center>ข้อมูลห้องพัก</center></h1>

        <!-- Dropdown for Add Data -->
        <div class="dropdown">
            <button class="btn-ceata dropdown-button">เพิ่มข้อมูล</button>
            <div class="dropdown-content">
                <a href="add.php">เพิ่มข้อมูลห้อง</a>
                <a href="../custom/addcustomer.php">เพิ่มข้อมูลลูกค้า</a>
                <a href="../rental/add_rental.php">เพิ่มข้อมูลเช่าห้อง</a>
            </div>
        </div>
        
        <button onclick="window.location.href='../menu.php';" class="btn-ta">กลับ</button>

        <br><br><br>

        <div class="search-container">
            <form method="GET" action="">
                <select name="search_type" class="search-input">
                    <option value="Room_mumber" <?php if($search_type == 'Room_mumber') echo 'selected'; ?>>หมายเลขห้อง</option>
                    <option value="Type_code" <?php if($search_type == 'Type_code') echo 'selected'; ?>>รหัสประเภท</option>
                </select>
                <input type="text" name="search_query" class="search-input" placeholder="ค้นหา..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" class="search-button">ค้นหา</button>
            </form>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>หมายเลขห้อง</th>
                <th>ราคาห้อง</th>
                <th>รหัสประเภท</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['Room_mumber']); ?></a></td>
                        <td><?php echo htmlspecialchars($row['Room_price']); ?></td>
                        <td><?php echo htmlspecialchars($row['Type_code']); ?></td>
                        <td>
                            <button type="button" class="btn btn-update" onclick="window.location.href='update.php?id=<?php echo urlencode($row['Room_mumber']); ?>';">เเก้ไข</button>
                            <button type="button" class="btn btn-delete" onclick="if(confirm('คุณแน่ใจหรือว่าต้องการลบข้อมูลนี้?')) { window.location.href='delete.php?Room_mumber=<?php echo urlencode($row['Room_mumber']); ?>'; }">ลบ</button>

                        </td>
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

<?php
// Close connection
$conn->close();
?>
