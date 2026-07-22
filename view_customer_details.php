<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

// สร้างการเชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);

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
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดข้อมูลลูกค้า</title>
    <link rel="stylesheet" href="../sty.css">
    <style>
        /* สไตล์พื้นฐาน */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f8ff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #007bff;
            font-size: 28px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th, table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        table td {
            color: #555;
        }

        .btn-container {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding: 10px 0;
            background-color: #f8f9fa;
            color: #555;
        }

        .footer a {
            color: #007bff;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>รายละเอียดข้อมูลลูกค้า</h1>
        <table>
            <tr>
                <th>ข้อมูล</th>
                <th>รายละเอียด</th>
            </tr>
            <tr>
                <td>รหัสลูกค้า</td>
                <td><?php echo htmlspecialchars("A".$customer_details['Customer_ID']); ?></td>
            </tr>
            <tr>
                <td>ชื่อลูกค้า</td>
                <td><?php echo htmlspecialchars($customer_details['CustumeName']); ?></td>
            </tr>
            <tr>
                <td>นามสกุล</td>
                <td><?php echo htmlspecialchars($customer_details['lastName']); ?></td>
            </tr>
            <tr>
                <td>เบอร์โทร</td>
                <td><?php echo htmlspecialchars($customer_details['Phone_number']); ?></td>
            </tr>
            <tr>
                <td>เลขห้อง</td>
                <td><?php echo htmlspecialchars($customer_details['Room_mumber']); ?></td>
            </tr>
            <tr>
                <td>ราคาห้อง</td>
                <td><?php echo htmlspecialchars($customer_details['Room_price']); ?> บาท</td>
            </tr>
            <tr>
                <td>ประเภทห้อง</td>
                <td><?php echo htmlspecialchars($customer_details['Type_code']); ?></td>
            </tr>
            <tr>
                <td>รหัสการเช่า</td>
                <td><?php echo htmlspecialchars($customer_details['rental_id']); ?></td>
            </tr>
            <tr>
                <td>วันที่เริ่มเช่า</td>
                <td><?php echo htmlspecialchars($customer_details['rental_start_date']); ?></td>
            </tr>
            <tr>
                <td>วันที่ต้องชำระเงิน</td>
                <td><?php echo htmlspecialchars($customer_details['rental_end_date']); ?></td>
            </tr>
            <tr>
                <td>สถานะการเช่า</td>
                <td><?php echo htmlspecialchars($customer_details['rental_status']); ?></td>
            </tr>
            <tr>
                <td>สถานะการชำระเงิน</td>
                <td><?php echo htmlspecialchars($customer_details['payment_status']); ?></td>
            </tr>
            <tr>
                <td>วิธีการชำระเงิน</td>
                <td><?php echo htmlspecialchars($customer_details['payment_method']); ?></td>
            </tr>
            <tr>
                <td>หมายเหตุ</td>
                <td><?php echo htmlspecialchars($customer_details['notes']); ?></td>
            </tr>
        </table>
        <div class="btn-container">
            <button class="btn" onclick="window.location.href='menu.php';">
                <span>🔙</span> กลับ
            </button>
        </div>
    </div>
    
</body>
</html>
