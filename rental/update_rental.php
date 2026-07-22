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

if (isset($_GET['id'])) {
    $rental_id = $_GET['id'];

    // ดึงข้อมูลจากฐานข้อมูล
    $query = "SELECT * FROM rental_information WHERE rental_id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $rental_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "ไม่พบข้อมูลการเช่าที่ต้องการแก้ไข";
        exit;
    }

    // ถ้าผู้ใช้ส่งข้อมูลมาในฟอร์ม ให้ทำการอัพเดตข้อมูล
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $room_number = $_POST['room_number'];
        $customer_id = $_POST['customer_id'];
        $rental_start_date = $_POST['rental_start_date'];
        $rental_end_date = $_POST['rental_end_date'];
        $rental_status = $_POST['rental_status'];
        $payment_status = $_POST['payment_status'];
        $payment_method = $_POST['payment_method'];
        $notes = $_POST['notes'];

        $update_query = "UPDATE rental_information SET room_number = ?, customer_id = ?, rental_start_date = ?, rental_end_date = ?, rental_status = ?, payment_status = ?, payment_method = ?, notes = ? WHERE rental_id = ?";
        $update_stmt = $conn->prepare($update_query);
        if ($update_stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $update_stmt->bind_param("iissssssi", $room_number, $customer_id, $rental_start_date, $rental_end_date, $rental_status, $payment_status, $payment_method, $notes, $rental_id);

        if ($update_stmt->execute()) {
            echo "<script>alert('ข้อมูลการเช่าถูกอัพเดตเรียบร้อยแล้ว'); window.location.href='rental_information.php';</script>";
        } else {
            echo "Error: " . $update_stmt->error;
        }

        $update_stmt->close();
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลการเช่า</title>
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
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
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
        button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            width: 100%;
            margin-bottom: 10px;
        }
        .btn-back {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>แก้ไขข้อมูลการเช่า</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label for="room_number">หมายเลขห้อง:</label>
                <input type="text" name="room_number" value="<?php echo htmlspecialchars($row['room_number']); ?>" required readonly><br>
            </div>

            <div class="form-group">
                <label for="customer_id">รหัสลูกค้า:</label>
                <input type="text" name="customer_id" value="<?php echo htmlspecialchars($row['customer_id']); ?>" required readonly><br>
            </div>

            <div class="form-group">
                <label for="rental_start_date">วันที่เช่า:</label>
                <input type="date" name="rental_start_date" value="<?php echo htmlspecialchars($row['rental_start_date']); ?>" required><br>
            </div>

            <div class="form-group">
                <label for="rental_end_date">วันที่ต้องชำระเงิน:</label>
                <input type="date" name="rental_end_date" value="<?php echo htmlspecialchars($row['rental_end_date']); ?>"><br>
            </div>

            <div class="form-group">
                <label for="rental_status">สถานะการเช่า:</label>
                <input type="text" name="rental_status" value="<?php echo htmlspecialchars($row['rental_status']); ?>" required><br>
            </div>

            <div class="form-group">
                <label for="payment_status">สถานะการชำระเงิน:</label>
                <input type="text" name="payment_status" value="<?php echo htmlspecialchars($row['payment_status']); ?>" required><br>
            </div>

            <div class="form-group">
                <label for="payment_method">วิธีการชำระเงิน:</label>
                <input type="text" name="payment_method" value="<?php echo htmlspecialchars($row['payment_method']); ?>"><br>
            </div>

            <div class="form-group">
                <label for="notes">หมายเหตุ:</label>
                <textarea name="notes" rows="4"><?php echo htmlspecialchars($row['notes']); ?></textarea><br>
            </div>

            <div class="form-group">
                <input type="submit" value="เเก้ไขข้อมูล">

            </div>
            <button type="button" class="btn-back" onclick="window.location.href='rental_information.php'">กลับ</button>
        </form>
    </div>
</body>
</html>
