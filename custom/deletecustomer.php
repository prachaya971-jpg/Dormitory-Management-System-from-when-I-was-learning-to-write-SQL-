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

if (isset($_GET['Customer_ID'])) {
    $id = $_GET['Customer_ID'];

    // ตรวจสอบว่าผู้ใช้นี้มีข้อมูลการเช่าอยู่หรือไม่
    $check_sql = "SELECT * FROM rental_information WHERE customer_id = ?";
    if ($check_stmt = $conn->prepare($check_sql)) {
        $check_stmt->bind_param("i", $id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            // แจ้งเตือนผู้ใช้งาน
            echo "<script>
                    alert('ไม่สามารถลบผู้ใช้งานได้ เนื่องจากผู้ใช้นี้มีข้อมูลการเช่าอยู่');
                    window.location.href = 'Customer information.php';
                  </script>";
        } else {
            // หากไม่มีข้อมูลการเช่า ให้ลบข้อมูลใน customerinformation
            $sql = "DELETE FROM customerinformation WHERE Customer_ID = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("i", $id);

                if ($stmt->execute()) {
                    // ลบสำเร็จ
                    echo "<script>
                            alert('ลบข้อมูลผู้ใช้งานสำเร็จ');
                            window.location.href = 'Customer information.php';
                          </script>";
                } else {
                    echo "Error deleting record: " . $conn->error;
                }

                $stmt->close();
            }
        }
        $check_stmt->close();
    }
}

$conn->close();
?>
