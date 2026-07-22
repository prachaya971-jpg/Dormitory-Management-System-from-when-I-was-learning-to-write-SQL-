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

if (isset($_GET['Rental_ID'])) {
    $rental_id = $_GET['Rental_ID'];

    // สร้างคำสั่ง SQL เพื่อทำการลบข้อมูล
    $query = "DELETE FROM rental_information WHERE rental_id = ?";

    // เตรียมคำสั่ง SQL
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    // ผูกค่าตัวแปร
    $stmt->bind_param("i", $rental_id);

    // ลบข้อมูลจากฐานข้อมูล
    if ($stmt->execute()) {
        echo "<script>alert('ข้อมูลการเช่าถูกลบเรียบร้อยแล้ว'); window.location.href='rental_information.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // ปิดคำสั่ง SQL
    $stmt->close();
} else {
    echo "Invalid request.";
}

$conn->close();
?>
