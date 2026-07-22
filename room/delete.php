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

if (isset($_GET['Room_mumber'])) {
    $id = $_GET['Room_mumber'];

    // ตรวจสอบว่าห้องมีผู้เช่าหรือไม่
    $check_sql = "SELECT COUNT(*) as count FROM rental_information WHERE room_number = ?";
    if ($check_stmt = $conn->prepare($check_sql)) {
        $check_stmt->bind_param("s", $id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result()->fetch_assoc();

        if ($check_result['count'] > 0) {
            echo "<script>
                    alert('ไม่สามารถลบห้องได้ เนื่องจากยังมีผู้เช่าอยู่');
                    window.location.href = 'room information.php';
                  </script>";
        } else {
            // SQL to delete a record
            $sql = "DELETE FROM `room information` WHERE Room_mumber = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $id);
                if ($stmt->execute()) {
                    header("Location: room information.php");
                    exit();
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
