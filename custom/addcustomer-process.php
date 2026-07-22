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

// Query to get rooms that are available (not yet rented)
$query = "SELECT r.Room_mumber 
          FROM `room information` r
          LEFT JOIN `customerinformation` c ON r.Room_mumber = c.Room_mumber
          WHERE c.Room_mumber IS NULL";

$result = $conn->query($query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customerName = $_POST['customerName'];
    $lastName = $_POST['lastName'];
    $phoneNumber = $_POST['phoneNumber'];
    $roomNumber = $_POST['roomNumber'];

    // Check if the phone number already exists in the customerinformation table
    $check_phone_query = "SELECT * FROM customerinformation WHERE Phone_number = ?";
    $stmt_check_phone = $conn->prepare($check_phone_query);
    $stmt_check_phone->bind_param("s", $phoneNumber);
    $stmt_check_phone->execute();
    $stmt_check_phone->store_result();

    if ($stmt_check_phone->num_rows > 0) {
        echo "<script>alert('เบอร์โทรนี้มีการใช้งานแล้ว กรุณากรอกเบอร์โทรใหม่'); window.history.back();</script>";
    } else {
        // Check if the room number already exists in the customerinformation table
        $check_room_query = "SELECT * FROM customerinformation WHERE Room_mumber = ?";
        $stmt_check_room = $conn->prepare($check_room_query);
        $stmt_check_room->bind_param("i", $roomNumber);
        $stmt_check_room->execute();
        $stmt_check_room->store_result();

        if ($stmt_check_room->num_rows > 0) {
            echo "<script>alert('เลขห้องนี้มีผู้ใช้แล้ว กรุณากรอกเลขห้องใหม่'); window.history.back();</script>";
        } else {
            // Query to get the last Customer_ID
            $query_last_id = "SELECT Customer_ID FROM customerinformation ORDER BY Customer_ID DESC LIMIT 1";
            $result_last_id = $conn->query($query_last_id);

            if ($result_last_id->num_rows > 0) {
                $row = $result_last_id->fetch_assoc();
                $last_id = $row['Customer_ID'];

                // Increment by 1
                $new_id = $last_id + 1;
            } else {
                // If no records, start with 100
                $new_id = 100;
            }

            // Prepare and bind for insertion
            $stmt = $conn->prepare("INSERT INTO customerinformation (Customer_ID, CustumeName, lastName, Phone_number, Room_mumber) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $new_id, $customerName, $lastName, $phoneNumber, $roomNumber);

            if ($stmt->execute()) {
                header("Location:Customer information.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        }

        $stmt_check_room->close();
    }

    $stmt_check_phone->close();
}

$conn->close();
?>
