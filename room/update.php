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
    // If no ID is provided, redirect to the customer information page
    echo "<script>alert('room ID is not provided.'); window.location.href='room%20information.php';</script>";
    exit;
}

// Fetch customer details based on Customer_ID
$query = "SELECT Room_mumber, Room_price, Type_code FROM `room information` WHERE Room_mumber = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Check if the customer exists
if (!$row) {
    echo "<script>alert('room not found.'); window.location.href='room%20information.php';</script>";
    exit;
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
        .form-container select::-ms-expand {
            display: none;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
     
        .form-container select, .form-container input {
            border-radius: 4px;
            padding: 8px;
            width: 100%;
            margin-top: 5px;
        }
    </style>
</head> 
<body>
    <div class="form-container">
        <h1>แก้ไขข้อมูลห้อง</h1>
        <form action="updateprocess.php" method="POST">
            <input type="hidden" name="original_id" value="<?php echo $row['Room_mumber']; ?>" required readonly>

            <label for="roomNumber">เลขห้อง:</label>
<input type="number" id="roomNumber" name="roomNumber" value="<?php echo $row['Room_mumber']; ?>" required min="100" max="499" placeholder="กรอกเลขห้อง 3 หลัก" required readonly>
<span id="error-message" style="color: red; display: none;">กรุณากรอกเลขห้อง 3 หลัก</span>

<label for="Ty">ประเภทห้อง:</label>
            <select name="Ty" id="Ty" required onchange="updatePrice()">
                <option value="พัดลม" <?php echo ($row['Type_code'] == 'พัดลม') ? 'selected' : ''; ?>>พัดลม</option>
                <option value="แอร์" <?php echo ($row['Type_code'] == 'แอร์') ? 'selected' : ''; ?>>แอร์</option>
            </select>

            <label for="Room_price">ราคาห้อง:</label>
            <input type="number" id="Room_price" name="Room_price" value="<?php echo $row['Room_price']; ?>" required readonly>

            <button type="submit" class="btn-submit">บันทึก</button>

            


<script>
    document.getElementById('roomNumber').addEventListener('input', function() {
        var roomNumber = this.value;
        var errorMessage = document.getElementById('error-message');

        // ตรวจสอบว่าเป็นตัวเลขและอยู่ในช่วงที่กำหนด
        if (roomNumber === "" || (roomNumber >= 100 && roomNumber <= 410)) {
            errorMessage.style.display = 'none';
        } else {
            errorMessage.style.display = 'block';
        }
    });
</script>
<script>
        function updatePrice() {
            var roomType = document.getElementById("Ty").value;
            var priceField = document.getElementById("Room_price");

            if (roomType === "แอร์") {
                priceField.value = 3000;
            } else if (roomType === "พัดลม") {
                priceField.value = 2500;
            }
        }

        // ตั้งค่าราคาตอนโหลดหน้าเว็บ (ถ้าต้องการ)
        window.onload = updatePrice;
    </script>


            
            <button type="button" class="btn-back" onclick="window.location.href='room%20information.php'">กลับ</button>
        </form>
    </div>
</body>
</html>
