<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get Customer_ID from URL
if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];

    // Query to get customer details
    $query_customer = "SELECT Customer_ID, CustumeName, lastName, Phone_number, Room_mumber 
                       FROM customerinformation 
                       WHERE Customer_ID = ?";

    // Query to get rental details
    $query_rental = "SELECT rental_id, rental_start_date, rental_end_date, rental_status, payment_status, payment_method, notes
                     FROM rental_information
                     WHERE customer_id = ?";

    // Prepare and execute SQL for customer details
    $stmt_customer = $conn->prepare($query_customer);
    $stmt_customer->bind_param('i', $customer_id);
    $stmt_customer->execute();
    $result_customer = $stmt_customer->get_result();
    $customer_details = $result_customer->fetch_assoc();

    // Prepare and execute SQL for rental details
    $stmt_rental = $conn->prepare($query_rental);
    $stmt_rental->bind_param('i', $customer_id);
    $stmt_rental->execute();
    $result_rental = $stmt_rental->get_result();
    $rental_details = $result_rental->fetch_assoc();

    // Calculate overdue days
    $today = date('Y-m-d');
    $due_date = $rental_details['rental_end_date'];
    $overdue_days = (strtotime($today) - strtotime($due_date)) / (60 * 60 * 24);
    $overdue_message = ($overdue_days > 0) ? "$overdue_days วัน" : "ยังไม่เกินกำหนด";
} else {
    echo "<script>alert('ไม่มี ID ลูกค้า'); window.location.href='customer_information.php';</script>";
    exit;
}
?>
<?php
// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับ Customer_ID จาก URL
if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];

    // Query เพื่อดึงข้อมูลรายละเอียดลูกค้า
    $query_customer = "SELECT Customer_ID, CustumeName, lastName, Phone_number, Room_mumber 
                       FROM customerinformation 
                       WHERE Customer_ID = ?";

    // Query เพื่อดึงข้อมูลห้องพักที่เชื่อมโยงกัน
    $query_room = "SELECT r.Room_price, r.Type_code 
                   FROM `room information` r 
                   INNER JOIN customerinformation c ON r.Room_mumber = c.Room_mumber 
                   WHERE c.Customer_ID = ?";
            
    // Query เพื่อดึงข้อมูลการเช่าห้อง
    $query_rental = "SELECT rr.rental_id , rr.rental_start_date , rr.rental_end_date, rr.rental_status, rr.payment_status, rr.payment_method, rr.notes
                     FROM `rental_information` rr
                     INNER JOIN customerinformation c ON rr.room_number = c.Room_mumber 
                     WHERE c.Customer_ID = ?";

    // เตรียมและ execute คำสั่ง SQL สำหรับข้อมูลลูกค้า
    $stmt_customer = $conn->prepare($query_customer);
    $stmt_customer->bind_param('i', $customer_id);
    $stmt_customer->execute();
    $result_customer = $stmt_customer->get_result();
    $customer_details = $result_customer->fetch_assoc();

    if (!$customer_details) {
        echo "<script>alert('ไม่พบข้อมูลลูกค้า'); window.location.href='custom/customer information.php';</script>";
        exit;
    }

    // เตรียมและ execute คำสั่ง SQL สำหรับข้อมูลห้องพัก
    $stmt_room = $conn->prepare($query_room);
    $stmt_room->bind_param('i', $customer_id);
    $stmt_room->execute();
    $result_room = $stmt_room->get_result();
    $room_details = $result_room->fetch_assoc();

    // เตรียมและ execute คำสั่ง SQL สำหรับข้อมูลการเช่าห้อง
    $stmt_rental = $conn->prepare($query_rental);
    $stmt_rental->bind_param('i', $customer_id);
    $stmt_rental->execute();
    $result_rental = $stmt_rental->get_result();
    $rental_details = $result_rental->fetch_assoc();

    // Combine the details
    $customer_details['Room_price'] = $room_details['Room_price'] ?? 'ข้อมูลไม่พบ';
    $customer_details['Type_code'] = $room_details['Type_code'] ?? 'ข้อมูลไม่พบ';
    $customer_details['rental_id'] = $rental_details['rental_id'] ?? 'ข้อมูลไม่พบ';
    $customer_details['rental_start_date'] = $rental_details['rental_start_date'] ?? 'ข้อมูลไม่พบ';
    $customer_details['rental_end_date'] = $rental_details['rental_end_date'] ?? 'ข้อมูลไม่พบ';
    $customer_details['rental_status'] = $rental_details['rental_status'] ?? 'ข้อมูลไม่พบ';
    $customer_details['payment_status'] = $rental_details['payment_status'] ?? 'ข้อมูลไม่พบ';
    $customer_details['payment_method'] = $rental_details['payment_method'] ?? 'ข้อมูลไม่พบ';
    $customer_details['notes'] = $rental_details['notes'] ?? 'ข้อมูลไม่พบ';

} else {
    echo "<script>alert('ไม่มี ID ลูกค้า'); window.location.href='custom/customer information.php';</script>";
    exit;
}?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ใบเสร็จรับเงิน</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .receipt-container {
            width: 700px;
            margin: auto;
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            width: 150px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .details, .items, .summary {
            margin-bottom: 20px;
        }
        .details p, .summary p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items table th, .items table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }
        .items table th {
            background-color: #f4f4f4;
            color: #333;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #777;
        }
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        .btn-container button {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-container button:hover {
            background-color: #0056b3;
        }
        .form-container {
        margin-top: 20px;
        padding: 15px;
        background-color: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 8px;
        max-width: 500px;
        margin: auto;
    }
    .form-container label {
        font-size: 14px;
        font-weight: bold;
        color: #333;
        display: block;
        margin-bottom: 5px;
    }
    .form-container input,
    .form-container select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }
    .form-container select {
        background-color: #fff;
        cursor: pointer;
    }
    .form-container button {
        width: 100%;
        padding: 10px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        text-align: center;
    }
    .form-container button:hover {
        background-color: #0056b3;
    }
    .form-container .overdue-message {
        font-size: 14px;
        color: #d9534f;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .signature-section{
display: block;
}
.signature-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
    }

    .signature-item {
        text-align: center;
        flex: 1;
        margin: 0 10px; /* เพิ่มระยะห่างระหว่างลายเซ็น */
    }

    .signature-box {
        border-bottom: 1px solid #000;
        width: 80%;
        margin: 10px auto;
        height: 30px; /* ความสูงของกล่องลายเซ็น */
    }

    .signature-label {
        font-weight: bold;
        margin-bottom: 5px;
    }
    .table-container {
        margin-top: 20px;
        max-width: 600px;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        font-family: Arial, sans-serif;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table th,
    table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    table th {
        background-color: #f4f4f4;
        font-weight: bold;
    }

    table td {
        text-align: center;
    }

    .price-total {
        font-weight: bold;
        text-align: right;
        padding: 10px;
        background-color: #f9f9f9;
    }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <img src="Salford___Co.-removebg-preview.png" alt="">
            <h1>ใบเสร็จรับเงิน</h1>
        </div>
        <div class="details">
            <p><strong>รหัสลูกค้า:</strong> A<?php echo htmlspecialchars($customer_details['Customer_ID']); ?></p>
            <p><strong>ชื่อลูกค้า:</strong> <?php echo htmlspecialchars($customer_details['CustumeName'] . ' ' . $customer_details['lastName']); ?></p>
            <p><strong>เบอร์โทร:</strong> <?php echo htmlspecialchars($customer_details['Phone_number']); ?></p>
            <p><strong>เลขห้อง:</strong> <?php echo htmlspecialchars($customer_details['Room_mumber']); ?></p>
         <center>   <div class="table-container">
    
    <table>
        <thead>
            <tr>
                <th>รายการ</th>
                <th>จำนวน</th>
                <th>ราคา</th>
            </tr>
        </thead>
        <tbody>
    <tr>
        <td>ค่าเช่าห้อง</td>
        <td>1</td>
        <td><?php echo number_format(floor($customer_details['Room_price'])); ?> บาท</td>
    </tr>
</tbody>
<tfoot>
    <tr>
        <td colspan="2" class="price-total">รวมทั้งหมด</td>
        <td><?php echo number_format(floor($customer_details['Room_price'])); ?> บาท</td>
    </tr>
</tfoot>

    </table>
</div></center>
        </div>
        <form action="rental/rental_information.php" method="POST">
            <label for="payment_status">สถานะการชำระเงิน:</label>
            <select name="payment_status" id="payment_status">
                <option value="ชำระแล้ว" <?php echo $rental_details['payment_status'] == 'ชำระแล้ว' ? 'selected' : ''; ?>>ชำระแล้ว</option>
                <option value="ยังไม่ชำระ" <?php echo $rental_details['payment_status'] == 'ยังไม่ชำระ' ? 'selected' : ''; ?>>ยังไม่ชำระ</option>
            </select>
            
            <label for="payment_method">วิธีการชำระเงิน:</label>
            <input type="text" name="payment_method" value="<?php echo htmlspecialchars($rental_details['payment_method']); ?>"><br><br>
            <label for="due_date">วันที่ต้องชำระเงิน:</label>
<span><?php echo htmlspecialchars(date('d/m/Y', strtotime($rental_details['rental_end_date']))); ?></span><br><br>

<label for="today_date">วันที่ชำระเงิน:</label>
<span><?php echo date('d/m/Y'); ?></span><br><br>


            <label for="due_date">วันที่ต้องชำระถัดไป:</label> 
            <input type="date" name="due_date" value="<?php echo htmlspecialchars(date('Y-m-d', strtotime($rental_details['rental_end_date']))); ?>"><br><br>

            
           

            <input type="hidden" name="rental_id" value="<?php echo $rental_details['rental_id']; ?>">
            <input type="hidden" name="customer_id" value="<?php echo $customer_details['Customer_ID']; ?>">

            <button type="submit">บันทึกการแก้ไข</button>
        </form>

        <div class="signature-section">
    <div class="signature-item">
        <p class="signature-label">ลายเซ็นต์:</p>
        <div class="signature-box"></div>
        <p>ผู้รับเงิน</p>
    </div>
    <div class="signature-item">
        <p class="signature-label">ลายเซ็นต์:</p>
        <div class="signature-box"></div>
        <p>ผู้จ่ายเงิน</p>
    </div>
</div>

        <div class="btn-container">
            <button class="btn" onclick="window.print();">พิมพ์เสร็จ</button>
        </div>
    </div>

    <div class="footer">
        <p>ขอบคุณที่ใช้บริการ</p>
    </div>
</body>
</html>
