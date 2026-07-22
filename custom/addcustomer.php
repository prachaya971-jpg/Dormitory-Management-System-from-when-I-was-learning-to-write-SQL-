<?php
// สร้างการเชื่อมต่อกับฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ดึงข้อมูลห้องที่ยังว่าง
$query_rooms = "SELECT Room_mumber FROM `room information`";
$result_rooms = $conn->query($query_rooms);

// ดึงข้อมูลห้องที่มีผู้เช่า
$query_occupied_rooms = "SELECT Room_mumber FROM customerinformation";
$result_occupied = $conn->query($query_occupied_rooms);

$occupied_rooms = [];
while ($row = $result_occupied->fetch_assoc()) {
    $occupied_rooms[] = $row['Room_mumber']; // เก็บห้องที่มีผู้เช่า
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
        .form-signin {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: auto;
        }
        h1 {
            color: #333333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333333;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #cccccc;
            border-radius: 5px;
        }
        .form-group button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
        }
        .form-group button.cancel {
            background-color: #f44336;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
     
        .form-group select, .form-group input {
            border-radius: 4px;
            padding: 8px;
            width: 100%;
            margin-top: 5px;
        }
        .cancel:hover, button[type="submit"]:hover {
            cursor: pointer;
        }
    </style>
</head>
<body>
<main class="form-signin w-100 m-auto">
    <div>
        <h1 class="h3 mb-3 fw-normal"><center>เพิ่มข้อมูลลูกค้า</center></h1>
    </div>
    <form action="addcustomer-process.php" method="POST">
    
        <div class="form-group">
            <label for="customerName">ชื่อ:</label>
            <input type="text" id="customerName" name="customerName" required>
        </div>
        <div class="form-group">
            <label for="lastName">นามสกุล:</label>
            <input type="text" id="lastName" name="lastName" required>
        </div>
        <div class="form-group">
            <label for="phoneNumber">เบอร์โทร:</label>
            <input type="text" id="phoneNumber" name="phoneNumber" required pattern="\d{10}" title="กรุณากรอกเบอร์โทรศัพท์ 10 หลัก">
        </div>

       
        <div class="form-group">
            <label for="roomNumber">เลือกเลขห้อง:</label>
            <select name="roomNumber" id="roomNumber" class="form-control" required>
                <option value="">เลือกห้อง</option>
                <?php
                // แสดงห้องที่ยังว่าง
                if ($result_rooms->num_rows > 0) {
                    while ($row = $result_rooms->fetch_assoc()) {
                        // ถ้าห้องยังไม่มีผู้เช่าให้แสดง
                        if (!in_array($row['Room_mumber'], $occupied_rooms)) {
                            echo "<option value='" . $row['Room_mumber'] . "'>" . $row['Room_mumber'] . "</option>";
                        }
                    }
                } else {
                    echo "<option value=''>ห้องทั้งหมดถูกจองแล้ว</option>";
                }
                ?>
            </select>
        </div>

<?php
$conn->close();
?>

    

        <div class="form-group">
            <button type="submit">เพิ่มข้อมูล</button>
            <button type="button" class="cancel" onclick="window.location.href='Customer information.php'">ยกเลิก</button>
        </div>
    
    </form>
</main>
</body>
</html>
