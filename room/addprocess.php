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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roomid = $_POST['roomid'] ?? ''; // Room number input
    $price = $_POST['price'] ?? ''; // Price input
    $type = $_POST['type'] ?? ''; // Type input

    // Validate form data
    if (empty($roomid) || empty($price) || empty($type)) {
        echo "<script>alert('Please fill all required fields.'); window.history.back();</script>";
        exit();
    }

    // Check if the room number already exists in the database
    $check_query = "SELECT * FROM `room information` WHERE Room_mumber = ?";
    $stmt_check = $conn->prepare($check_query);
    $stmt_check->bind_param("s", $roomid);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Room number already exists
        echo "<script>alert('เลขห้องนี้มีผู้ใช้แล้ว กรุณากรอกเลขห้องใหม่'); window.history.back();</script>";
    } else {
        // Prepare and bind for insertion
        $stmt = $conn->prepare("INSERT INTO `room information` (Room_mumber, Room_price, Type_code) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $roomid, $price, $type);

        if ($stmt->execute()) {
            // Redirect to the room information page after successful insertion
            header("Location: room information.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $stmt_check->close();
}

$conn->close();
?>
