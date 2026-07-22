<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// เช็คการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่งข้อมูลมาจากฟอร์มหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $room_number = $_POST['room_number'];
    $customer_id = $_POST['customer_id'];
    $rental_start_date = $_POST['rental_start_date'];
    $rental_end_date = $_POST['rental_end_date'];
    $rental_status = $_POST['rental_status'];
    $payment_status = $_POST['payment_status'];
    $payment_method = $_POST['payment_method'];
    $notes = $_POST['notes'];

    // ตรวจสอบว่ามีข้อมูลการเช่าที่มีรหัสลูกค้าและหมายเลขห้องเดียวกันอยู่แล้วหรือไม่
    $check_query = "SELECT * FROM rental_information WHERE room_number = ? AND customer_id = ?";
    $stmt_check = $conn->prepare($check_query);
    $stmt_check->bind_param("ii", $room_number, $customer_id);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // หากมีข้อมูลการเช่าที่มีรหัสลูกค้าและหมายเลขห้องเดียวกันอยู่แล้ว
        echo "<script>alert('การเช่านี้มีการกรอกข้อมูลแล้ว'); window.location.href='rental_information.php';</script>";
    } else {
        // หากไม่มีข้อมูลการเช่าที่มีรหัสลูกค้าและหมายเลขห้องเดียวกัน
        // สร้างคำสั่ง SQL
        $query = "INSERT INTO rental_information (room_number, customer_id, rental_start_date, rental_end_date, rental_status, payment_status, payment_method, notes) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        // เตรียมคำสั่ง SQL
        $stmt = $conn->prepare($query);
        // ผูกค่าต่างๆ
        $stmt->bind_param("iissssss", $room_number, $customer_id, $rental_start_date, $rental_end_date, $rental_status, $payment_status, $payment_method, $notes);

        // ตรวจสอบการทำงานของคำสั่ง SQL
        if ($stmt->execute()) {
            echo "<script>alert('เพิ่มข้อมูลการเช่าสำเร็จ'); window.location.href='rental_information.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $stmt_check->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลการเช่า</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 100%;
        }
        .form-container h1 {
            text-align: center;
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        /* เพิ่มสไตล์ให้กับ select */
        .form-group select {
            padding: 12px 15px;
            background-color: #f9f9f9;
            color: #333;
            transition: border-color 0.3s, background-color 0.3s;
        }
        .form-group select:focus {
            border-color: #4CAF50;
            background-color: #e6f7e6;
            outline: none;
        }
        /* เพิ่มสไตล์ให้กับ option */
        .form-group select option {
            font-size: 16px;
            color: #333;
        }
        .form-group select option:hover {
            background-color: #f0f0f0;
        }
        .form-group input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .form-group input[type="submit"]:hover {
            background-color: #45a049;
        }
        .form-group button.cancel {
            background-color: #f44336; /* Red */
            color: white;
             padding: 10px 227px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-right: 10px;
        }
        .form-group button.cancel:hover {
            background-color: #e53935; /* Darker red */
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>เพิ่มข้อมูลการเช่า</h1>
        <form method="POST" action="">
        

        
        <div class="form-group">
    <label>รหัสลูกค้า:</label>
    <select name="customer_id" id="customer_id" required onchange="fetchRoomNumber()">
        <option value="" disabled selected>กรุณาเลือกรหัสลูกค้า</option> <!-- Placeholder -->
        <?php
        // Query to get all customer IDs that are not in rental_information
        $query = "SELECT Customer_ID FROM customerinformation WHERE Customer_ID NOT IN (SELECT customer_id FROM rental_information)";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            // Populate the dropdown with available customer IDs
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['Customer_ID'] . "'>" . $row['Customer_ID'] . "</option>";
            }
        } else {
            echo "<option disabled>ไม่มีรหัสลูกค้าที่สามารถเลือกได้</option>";
        }
        ?>
    </select>
</div>


<div class="form-group">
    <label>หมายเลขห้อง:</label>
    <input type="text" name="room_number" id="room_number" required readonly>
</div>
<div class="form-group">
    <label>วันที่เช่า:</label>
    <input type="date" id="rental_start_date" name="rental_start_date" required>
</div>
<div class="form-group">
    <label>วันที่ต้องชำระเงิน:</label>
    <input type="date"   id="rental_end_date" name="rental_end_date" required>
</div>
<div id="error-message" style="color: red; display: none;">วันที่ออกต้องมากกว่าวันที่เช่า</div>
            <div class="form-group">
                <label>สถานะการเช่า:</label>
                <select name="rental_status" required>
                    <option value="เช่าอยู่">เช่าอยู่</option>
                    <option value="ออกเเล้ว">ออกเเล้ว</option>
                </select>
            </div>
            <div class="form-group">
                <label>สถานะการชำระเงิน:</label>
                <select name="payment_status" required>
                    <option value="ยังไม่ชำระเงิน">ยังไม่ชำระเงิน</option>
                    <option value="ชำระเงินแล้ว">ชำระเงินแล้ว</option>
                    <option value="ยกเลิก">ยกเลิก</option>
                </select>
            </div>
            <div class="form-group">
                <label>วิธีการชำระเงิน:</label>
                <select name="payment_method" required>
                    <option value="โอนเงินผ่านธนาคาร">โอนเงินผ่านธนาคาร</option>
                  
                    <option value="เงินสด">เงินสด</option>
                </select>
            </div>
            <div class="form-group">
                <label>หมายเหตุ:</label>
                <textarea name="notes" rows="4"></textarea>
            </div>
            <div class="form-group">
                <input type="submit" value="เพิ่มข้อมูล">
                
            </div>
            <div class="form-group">
                
                <button type="button" class="cancel" onclick="window.location.href='rental_information.php'">ยกเลิก</button>
            </div>
        </form>
      
    </div>
    
    
<script>
    function fetchRoomNumber() {
        // Get the selected customer ID
        var customerId = document.getElementById("customer_id").value;

        // Send an AJAX request to fetch the room number
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "fetch_room_number.php?customer_id=" + customerId, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                // Set the room number in the input field
                document.getElementById("room_number").value = xhr.responseText;
            }
        };
        xhr.send();
    }
</script>
</body>
</html>
