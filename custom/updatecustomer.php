<?php
// Database connection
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

// Get Customer_ID from the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    echo "<script>alert('Customer ID is not provided.'); window.location.href='Customer%20information.php';</script>";
    exit;
}

// Fetch current customer details
$query = "SELECT Customer_ID, CustumeName, lastName, Phone_number, Room_mumber FROM customerinformation WHERE Customer_ID = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Check if the customer exists
if (!$row) {
    echo "<script>alert('Customer not found.'); window.location.href='Customer%20information.php';</script>";
    exit;
}

$currentRoom = $row['Room_mumber'];

// Fetch available rooms including the current room of the customer
$room_query = "
    SELECT ri.Room_mumber 
    FROM `room information` ri
    LEFT JOIN `customerinformation` ci ON ri.Room_mumber = ci.Room_mumber AND ci.Customer_ID != '$id'
    WHERE ci.Room_mumber IS NULL OR ri.Room_mumber = '$currentRoom'
";
$room_result = mysqli_query($conn, $room_query);

if (!$room_result) {
    die("Error fetching rooms: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        .form-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333333;
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            color: #333333;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #dddddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            width: 100%;
            margin-bottom: 10px;
        }

        .btn-submit {
            background-color: #4CAF50;
            color: white;
        }

        .btn-back {
            background-color: #f44336;
            color: white;
        }

        .btn-submit:hover, .btn-back:hover {
            opacity: 0.8;
        }

        .error-message {
            color: red;
            font-size: 12px;
            display: none;
        }
        .form-group select, .form-group input {
            border-radius: 4px;
            padding: 8px;
            width: 100%;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>แก้ไขข้อมูลลูกค้า</h1>
        <form action="updatecustomerprocess.php" method="POST">
            <input type="hidden" name="original_id" value="<?php echo $row['Customer_ID']; ?>"required readonly>

            <label for="Customer_ID">รหัสลูกค้า:</label>
            <input type="text" name="Customer_ID" value="<?php echo $row['Customer_ID']; ?>" required readonly>

            <label for="CustumeName">ชื่อลูกค้า:</label>
            <input type="text" name="CustumeName" value="<?php echo $row['CustumeName']; ?>" required>

            <label for="lastName">นามสกุล:</label>
            <input type="text" name="lastName" value="<?php echo $row['lastName']; ?>" required>

            <label for="Phone_number">เบอร์โทร:</label>
            <input type="text" name="Phone_number" value="<?php echo $row['Phone_number']; ?>" required pattern="\d{10}" title="กรุณากรอกเบอร์โทรศัพท์ 10 หลัก">

            
            <div class="form-group">
    <label for="roomNumber">เลือกเลขห้อง:</label>
    <select name="roomNumber" id="roomNumber" required>
        <option value="">เลือกห้อง</option>
        <?php
        // Display available rooms in dropdown
        if (mysqli_num_rows($room_result) > 0) {
            while ($room_row = mysqli_fetch_assoc($room_result)) {
                $selected = $room_row['Room_mumber'] == $currentRoom ? "selected" : "";
                echo "<option value='" . $room_row['Room_mumber'] . "' $selected>" . $room_row['Room_mumber'] . "</option>";
            }
        } else {
            echo "<option value=''>ห้องทั้งหมดถูกจองแล้ว</option>";
        }
        ?>
    </select><br><br>
</div>



<script>
    document.getElementById('roomNumber').addEventListener('input', function() {
        var roomNumber = this.value;
        var errorMessage = document.getElementById('error-message');

        // ตรวจสอบว่าเป็นตัวเลขและอยู่ในช่วงที่กำหนด
        if (roomNumber === "" || (roomNumber >= 100 && roomNumber <= 499)) {
            errorMessage.style.display = 'none';
        } else {
            errorMessage.style.display = 'block';
        }
    });
</script>


            <button type="submit" class="btn-submit">บันทึก</button>
            <button type="button" class="btn-back" onclick="window.location.href='Customer%20information.php'">กลับ</button>
        </form>
    </div>
</body>
</html>
